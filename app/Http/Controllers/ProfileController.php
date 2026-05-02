<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        try {
            $user = Auth::user();

            // 1. Validate dữ liệu cơ bản
            $request->validate([
                'name' => 'required|string|max:255',
                'new_password' => ['nullable', 'confirmed', Password::min(8)],
            ]);

            // 2. Xử lý đổi mật khẩu (nếu có nhập mật khẩu mới)
            if ($request->filled('new_password')) {
                // Kiểm tra mật khẩu hiện tại có đúng không
                if (!Hash::check($request->current_password, $user->password)) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Mật khẩu hiện tại không chính xác!'
                    ], 422);
                }
                $user->password = Hash::make($request->new_password);
            }

            // 3. Cập nhật thông tin text
            $user->name = $request->name;
            $user->gender = $request->gender;
            $user->birthday = $request->birthday;
            $user->bio = $request->bio;

            // 4. Xử lý Avatar (Base64)
            if ($request->filled('avatar') && str_contains($request->avatar, 'data:image')) {
                // Xóa ảnh cũ nếu cần (tùy chọn)
                if ($user->avatar) Storage::disk('public')->delete($user->avatar);
                $user->avatar = $this->saveImage($request->avatar, 'avatars');
            }

            // 5. Xử lý Cover (Base64)
            if ($request->filled('cover') && str_contains($request->cover, 'data:image')) {
                // Xóa ảnh cũ nếu cần (tùy chọn)
                if ($user->cover) Storage::disk('public')->delete($user->cover);
                $user->cover = $this->saveImage($request->cover, 'covers');
            }

            $user->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Cập nhật thông tin thành công!'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => collect($e->errors())->flatten()->first()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }

    private function saveImage($base64Data, $folder)
    {
        $parts = explode(',', $base64Data);
        if (count($parts) < 2) return null;

        $decodedImage = base64_decode($parts[1]);
        $fileName = Str::random(15) . '_' . time() . '.jpg';
        $filePath = "{$folder}/{$fileName}";
        
        Storage::disk('public')->put($filePath, $decodedImage);

        return $filePath;
    }
}