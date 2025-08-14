<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;
use Exception;
class CaptchaController extends Controller
{
    public function getCaptcha()
    {  
        
        try{
           
            $code = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6);          
            Session::put('captcha', $code);        
            $img = Image::canvas(150, 40, '#f4f4f4');                   
            $img->text($code, 75, 25, function ($font) {
                $font->file(public_path('fonts/arial/arial.ttf')); // Ensure this font exists
                $font->size(24);
                $font->color('#000');
                $font->align('center');
                $font->valign('center');
            });    
            return $img->response('png');
        }catch(Exception $e){
            dd('Error: ' . $e->getMessage());
        }
        
    }
}

