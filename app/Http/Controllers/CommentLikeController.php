<?php

namespace App\Http\Controllers;

use App\Models\AssignmentComment;
use App\Models\CommentLike;
use Illuminate\Http\Request;

class CommentLikeController extends Controller
{
    public function like($id)
    {
        $comment = AssignmentComment::findOrFail($id);
        $user = auth('intern')->user() ?? auth('hr')->user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $userType = auth('intern')->check() ? 'intern' : 'hr';

        $existing = CommentLike::where([
            ['comment_id', $id],
            ['user_id', $user->id],
            ['user_type', $userType],
        ])->first();

        if ($existing && $existing->type === 'like') {
            $existing->delete();
            $comment->likes -= 1;
            $liked = false;
        } else {
            if ($existing) {
                if ($existing->type === 'dislike') {
                    $comment->dislikes -= 1;
                }
                $existing->update(['type' => 'like']);
            } else {
                CommentLike::create([
                    'comment_id' => $id,
                    'user_id' => $user->id,
                    'user_type' => $userType,
                    'type' => 'like',
                ]);
            }
            $comment->likes += 1;
            $liked = true;
        }

        $comment->save();

        return response()->json([
            'liked' => $liked,
            'disliked' => false, // ป้องกัน JS พัง
            'likes' => $comment->likes,
            'dislikes' => $comment->dislikes,
        ]);
    }

    public function dislike($id)
    {
        $comment = AssignmentComment::findOrFail($id);
        $user = auth('intern')->user() ?? auth('hr')->user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $userType = auth('intern')->check() ? 'intern' : 'hr';

        $existing = CommentLike::where([
            ['comment_id', $id],
            ['user_id', $user->id],
            ['user_type', $userType],
        ])->first();

        if ($existing && $existing->type === 'dislike') {
            $existing->delete();
            $comment->dislikes -= 1;
            $disliked = false;
        } else {
            if ($existing) {
                if ($existing->type === 'like') {
                    $comment->likes -= 1;
                }
                $existing->update(['type' => 'dislike']);
            } else {
                CommentLike::create([
                    'comment_id' => $id,
                    'user_id' => $user->id,
                    'user_type' => $userType,
                    'type' => 'dislike',
                ]);
            }
            $comment->dislikes += 1;
            $disliked = true;
        }

        $comment->save();

        return response()->json([
            'liked' => false, // ป้องกัน JS พัง
            'disliked' => $disliked,
            'likes' => $comment->likes,
            'dislikes' => $comment->dislikes,
        ]);
    }
}
