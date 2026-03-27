<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // --- UPDATED ADMIN EMAIL ---
        $isAdmin = $user->email === 'seremalahodariadmin@gmail.com';
        $adminAccount = User::where('email', 'seremalahodariadmin@gmail.com')->first();

        $contacts = collect();
        $activeContactId = null;
        $userOrders = collect(); 

        if ($isAdmin) {
            $contactIds = Message::where('receiver_id', $user->id)->pluck('sender_id')
                ->merge(Message::where('sender_id', $user->id)->pluck('receiver_id'))
                ->unique();
                
            $contacts = User::whereIn('id', $contactIds)->get();
            $activeContactId = $request->query('user', $contacts->first()->id ?? null);
            
            if ($activeContactId) {
                $userOrders = Order::where('user_id', $activeContactId)->latest()->get();
            }
        } else {
            $activeContactId = $adminAccount->id ?? null;
            // Provide a fallback if the admin account hasn't been created in the DB yet
            if ($adminAccount) {
                $contacts = collect([$adminAccount]);
            }
            $userOrders = Order::where('user_id', $user->id)->latest()->get();
        }

        $messages = [];
        $activeContact = null;

        if ($activeContactId) {
            $activeContact = User::find($activeContactId);
            
            $messages = Message::with('order')->where(function($q) use ($user, $activeContactId) {
                $q->where('sender_id', $user->id)->where('receiver_id', $activeContactId);
            })->orWhere(function($q) use ($user, $activeContactId) {
                $q->where('sender_id', $activeContactId)->where('receiver_id', $user->id);
            })->orderBy('created_at', 'asc')->get();

            Message::where('sender_id', $activeContactId)
                   ->where('receiver_id', $user->id)
                   ->where('is_read', false)
                   ->update(['is_read' => true]);
        }

        return view('messages.index', compact('contacts', 'messages', 'activeContact', 'isAdmin', 'userOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'nullable|string|max:1000',
            'receiver_id' => 'required|exists:users,id',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg,webm,mp3,wav,ogg,m4a,pdf,doc,docx,txt,zip,csv,xls,xlsx|max:10240', 
            'order_id' => 'nullable|exists:orders,id',
            'file_type' => 'nullable|string'
        ]);

        if (!$request->message && !$request->hasFile('attachment') && !$request->order_id) {
            return back()->with('error', 'Cannot send an empty message.');
        }

        $filePath = null;
        $fileType = $request->file_type; 

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filePath = $file->store('messages', 'public');
            
            if (!$fileType) {
                $mime = $file->getMimeType();
                if (str_starts_with($mime, 'image')) {
                    $fileType = 'image';
                } elseif (str_starts_with($mime, 'audio') || str_starts_with($mime, 'video')) {
                    $fileType = 'audio';
                } else {
                    $fileType = 'document';
                }
            }
        }

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'file_path' => $filePath,
            'file_type' => $fileType,
            'order_id' => $request->order_id
        ]);

        return back();
    }
}