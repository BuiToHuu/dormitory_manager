<?php

namespace Modules\User\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\User\app\Http\Requests\UserRequest ;
use Modules\User\app\Models\UserModel;
use Modules\User\app\Services\UserService;

class UserController extends Controller
{

    // Khởi tạo UserService để gọi service
    protected $userService;

    public function __construct(UserService $UserService)
    {
        $this->userService = $UserService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('user::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request) {
        // Sử dụng UserRequest để validate dữ liệu
        $validated = $request->validated();
        // Gọi service để tạo user
        $user = $this->userService->create($validated);
        return response()->json($user, 201);
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('user::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('user::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}

     public function me(Request $request): JsonResponse
    {
        try {
            $token = $request->bearerToken();
            
            if (!$token) {
                return response()->json([
                    'message' => 'Token không được cung cấp'
                ], 401);
            }
            $secret = config('jwt.secret');
            $algo = config('jwt.algorithm', 'HS256');
            
            

            $payload = JWT::decode($token, new Key($secret, $algo));
            
            if (!$payload) {
                return response()->json([
                    'message' => 'Token không hợp lệ'
                ], 401);
            }
            
            return response()->json([
                'message' => 'Thông tin user',
                'data' => $payload
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Có lỗi xảy ra',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
