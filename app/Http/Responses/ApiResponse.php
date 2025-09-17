<?php

namespace App\Http\Responses;

class ApiResponse
{
    /**
     * Retorna uma resposta de sucesso
     */
    public static function success($data = null, string $message = 'Operação realizada com sucesso', int $statusCode = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'errors' => null
        ], $statusCode);
    }

    /**
     * Retorna uma resposta de erro
     */
    public static function error(string $message = 'Erro na operação', $errors = null, int $statusCode = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
            'errors' => $errors
        ], $statusCode);
    }

    /**
     * Retorna uma resposta de erro de validação
     */
    public static function validationError($errors, string $message = 'Dados inválidos')
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
            'errors' => $errors
        ], 422);
    }

    /**
     * Retorna uma resposta de não encontrado
     */
    public static function notFound(string $message = 'Recurso não encontrado')
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
            'errors' => null
        ], 404);
    }

    /**
     * Retorna uma resposta de não autorizado
     */
    public static function unauthorized(string $message = 'Não autorizado')
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
            'errors' => null
        ], 401);
    }

    /**
     * Retorna uma resposta de acesso negado
     */
    public static function forbidden(string $message = 'Acesso negado')
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
            'errors' => null
        ], 403);
    }
}
