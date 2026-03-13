<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function login(Request $request){
            $credenciales = $request -> only('email', 'password');

            if(Auth::validate($credenciales)){
                $codigo = random_int(100000, 999999);
                //guardar el codigo
                $user =User::where('email', $request->email)->first();
                $user->codigo_verificacion = $codigo;
                $user->save();

                //Enviar correo, info sacada de stack overflow y laracasts
                Mail::raw("Hola, tu código de verificación para la API es: $codigo", function ($message) use ($user) {
                    $message->to($user->email)->subject('Tu código de acceso');
                });

                return response()->json(['status' => 'Credenciales correctas, correo enviado', 'codigo' => $codigo],200);
            }
            else{
                return response()->json([
                    'email'=>'La credenciales no son correctas'
                ],401);
            }
        }

    public function me(){
        return response()->json(auth('api')->user());
    }

        public function logout()
        {
            try {

                JWTAuth::invalidate(JWTAuth::getToken());

                return response()->json([
                    'message' => 'Sesión cerrada exitosamente'
                ], 200);

            } catch (Exception $e) {
                return response()->json([
                    'error' => 'No se pudo cerrar la sesión, el token podría ser inválido o ya expiró'
                ], 500);
            }
        }

        public function refresh()
        {
            try {
                $newToken = JWTAuth::refresh(JWTAuth::getToken());

                return response()->json([
                    'access_token' => $newToken,
                    'token_type' => 'bearer',
                    'message' => 'Token renovado exitosamente'
                ], 200);

            } catch (Exception $e) {
                return response()->json([
                    'error' => 'No se pudo renovar el token. Inicie sesión nuevamente.'
                ], 401);
            }
        }
}
