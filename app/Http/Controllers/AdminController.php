<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\GalleryItem;
use App\Models\Comment;
use App\Models\Service;
use App\Models\Faq;
use App\Models\UserQuestion;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    public function showLogin()
    {
        // Forced login page every time
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if ($username === 'admin' && $password === 'admin321') {
            Session::put('admin_logged_in', true);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Hatalı kullanıcı adı veya şifre.');
    }

    public function logout()
    {
        Session::forget('admin_logged_in');
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        $galleryItems = GalleryItem::latest()->get();
        $pendingComments = Comment::where('is_approved', false)->with('galleryItem')->latest()->get();
        $services = Service::latest()->get();
        $faqs = Faq::all(); // Changed to all for management
        $unreadQuestions = UserQuestion::where('is_read', false)->latest()->get();
        $allQuestions = UserQuestion::latest()->get();
        return view('admin.dashboard', compact('galleryItems', 'pendingComments', 'services', 'faqs', 'unreadQuestions', 'allQuestions'));
    }

    public function approveComment($id)
    {
        Comment::findOrFail($id)->update(['is_approved' => true]);
        return back()->with('success', 'Yorum onaylandı.');
    }

    public function deleteComment($id)
    {
        Comment::findOrFail($id)->delete();
        return back()->with('success', 'Yorum silindi.');
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'description' => 'required|string',
        ]);

        if ($request->hasFile('photo')) {
            $imageName = time() . '_' . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('img'), $imageName);

            GalleryItem::create([
                'image_path' => $imageName,
                'description' => $request->description,
            ]);

            return back()->with('success', 'Fotoğraf başarıyla yüklendi.');
        }

        return back()->with('error', 'Dosya yüklenemedi.');
    }

    public function deletePhoto($id)
    {
        $item = GalleryItem::findOrFail($id);
        
        // Delete physical file
        $filePath = public_path('img/' . $item->image_path);
        if (File::exists($filePath)) {
            File::delete($filePath);
        }

        $item->delete();

        return back()->with('success', 'Fotoğraf silindi.');
    }

    public function storeService(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string',
        ]);

        Service::create($request->all());

        return back()->with('success', 'Hizmet başarıyla eklendi.');
    }

    public function deleteService($id)
    {
        Service::findOrFail($id)->delete();
        return back()->with('success', 'Hizmet silindi.');
    }

    public function storeFaq(Request $request)
    {
        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        Faq::create($request->all());

        return back()->with('success', 'Soru başarıyla eklendi.');
    }

    public function deleteFaq($id)
    {
        Faq::findOrFail($id)->delete();
        return back()->with('success', 'Soru silindi.');
    }

    public function updateFaq(Request $request, $id)
    {
        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        $faq = Faq::findOrFail($id);
        $faq->update($request->all());

        return back()->with('success', 'Soru başarıyla güncellendi.');
    }

    public function storeUserQuestion(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'question' => 'required|string',
        ]);

        UserQuestion::create($request->all());

        return back()->with('success', 'Sorunuz başarıyla iletildi. En kısa sürede size dönüş yapacağız.');
    }

    public function markQuestionRead($id)
    {
        UserQuestion::findOrFail($id)->update(['is_read' => true]);
        return back()->with('success', 'Soru okundu olarak işaretlendi.');
    }

    public function deleteUserQuestion($id)
    {
        UserQuestion::findOrFail($id)->delete();
        return back()->with('success', 'Soru silindi.');
    }
}
