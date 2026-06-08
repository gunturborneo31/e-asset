<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Auth\AuthenticationException; // <-- WAJIB TAMBAHKAN IMPORT INI

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * ========================================================================
     * INI ADALAH PERBAIKANNYA
     * ========================================================================
     *
     * Mengubah respons default untuk unauthenticated user.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Illuminate\Auth\AuthenticationException $exception
     * @return \Symfony\Component\HttpFoundation\Response
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        // Jika request mengharapkan JSON (semua request API kita),
        // kirim respons JSON 401, jangan redirect.
        if ($request->expectsJson()) {
            return response()->json(
                ['message' => 'Sesi Anda telah berakhir, silakan login kembali.'], 
                401
            );
        }

        // Untuk request web biasa (jika ada), biarkan redirect ke /login
        return redirect()->guest('/login');
    }
}