<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;
use App\Models\Role;
use App\Models\Carrera;
use App\Models\EstatusAlumno;
use App\Models\PerfilEstudiante;
use App\Models\Empresa;
use App\Models\Modalidad;

class WebAuthController extends Controller
{
    public function home()
    {
        return view('welcome', ['modalidades' => Modalidad::orderBy('nombre')->get()]);
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showForgotPassword()
    {
        return view('auth.passwords.email');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Si el correo está registrado, recibirás instrucciones para restablecer tu contraseña.');
        }

        return back()->withErrors(['email' => 'No fue posible enviar el enlace. Revisa el correo e inténtalo de nuevo.']);
    }

    public function showResetPassword(Request $request, $token)
    {
        return view('auth.passwords.reset', ['token' => $token, 'email' => $request->input('email')]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset($data, function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();
            event(new PasswordReset($user));
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Tu contraseña se actualizó. Ya puedes iniciar sesión.');
        }

        return back()->withErrors(['email' => 'El enlace no es válido o ya venció. Solicita uno nuevo.'])->withInput($request->only('email'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            if (!Auth::user()->activo) {
                Auth::logout();
                return back()->withErrors(['email' => 'Esta cuenta está desactivada.'])->onlyInput('email');
            }
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'El correo o la contraseña son incorrectos.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        $carreras = Carrera::all();
        return view('auth.register', compact('carreras'));
    }

    public function register(Request $request)
    {
        $request->merge(['rfc' => strtoupper(trim((string) $request->input('rfc')))]);
        $rules = [
            'role' => 'required|in:alumno,egresado,empresa',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ];
        if (in_array($request->input('role'), ['alumno', 'egresado'], true)) {
            $rules += [
                'nombre' => 'required|string|max:100',
                'apellidos' => 'required|string|max:100',
                'matricula' => 'required|string|max:30|unique:perfiles_estudiantes,matricula',
                'carrera_id' => 'required|exists:carreras,id',
                'semestre' => 'nullable|integer|min:1|max:12',
            ];
        } elseif ($request->input('role') === 'empresa') {
            $rules += [
                'razon_social' => 'required|string|max:150',
                'nombre_comercial' => 'required|string|max:150',
                'rfc' => 'required|string|min:12|max:13|regex:/^[A-Z&Ñ]{3,4}[0-9]{6}[A-Z0-9]{3}$/|unique:empresas,rfc',
            ];
        }
        $request->validate($rules);

        $user = DB::transaction(function () use ($request) {
            $role = Role::where('nombre', $request->role)->firstOrFail();

            $user = User::create([
                'role_id' => $role->id,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'activo' => true,
            ]);

            if (in_array($request->role, ['alumno', 'egresado'])) {
                $estatusNombre = $request->role === 'alumno' ? 'Estudiante Activo' : 'Pasante / Egresado';
                $estatusAlumno = EstatusAlumno::where('nombre', $estatusNombre)->firstOrFail();

                PerfilEstudiante::create([
                    'user_id' => $user->id,
                    'carrera_id' => $request->carrera_id,
                    'estatus_alumno_id' => $estatusAlumno->id,
                    'nombre' => $request->nombre,
                    'apellidos' => $request->apellidos,
                    'matricula' => $request->matricula,
                    'semestre' => $request->role === 'alumno' ? $request->semestre : null,
                ]);
            } else {
                Empresa::create([
                    'user_id' => $user->id,
                    'razon_social' => $request->razon_social,
                    'nombre_comercial' => $request->nombre_comercial,
                    'rfc' => strtoupper($request->rfc),
                    'verificada' => false,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        return $this->redirectByRole($user);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    private function redirectByRole(User $user)
    {
        $rol = $user->role->nombre;
        if ($rol === 'admin') return redirect()->route('admin.dashboard');
        if ($rol === 'empresa') return redirect()->route('empresa.dashboard');
        return redirect()->route('estudiante.dashboard');
    }
}
