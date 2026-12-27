<?php

use App\Models\General;
use App\Models\Media;
use App\Models\Country;
use App\Models\Cart;
use App\Models\WishList;
use App\Models\Post;
use App\Models\PostExtra;
use App\Models\Attribute;
use Carbon\Carbon;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;

function general(){
  return $general =General::first();
}

function websiteTitle($title=null){
  
  $hasTitle =$title?' - ':'';
  $text =general()->title;
  $text1=general()->subtitle;
  $text2=$text&&$text1?' - ':'';
  return $title.$hasTitle.$text.$text2.$text1;
}

function isMobileDevice() {
  return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo 
|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i" 
, $_SERVER["HTTP_USER_AGENT"]); 
}

function adminTheme(){
  $theme=general()->adminTheme.'.';
  if(isMobileDevice()){
    $theme=general()->adminTheme.'.';
  }
  return $theme;
}

function welcomeTheme(){
  $theme=general()->theme.'.';
  if(isMobileDevice()){
    $theme=general()->theme.'.';
  }
  return $theme;
}

function assetLink(){
  return general()->theme;
}

// Builds a correct public asset URL for dynamic/uploaded images (product images,
// media, logo, favicon, etc.). Old records were saved with a leading "public/"
// (e.g. "public/medies/xxx.jpg") which breaks the URL once served through the
// root index.php/.htaccess routing that already strips /public from the URL.
// This strips that leading "public/" (if present) before handing off to asset(),
// so it works for both old and newly uploaded paths without touching the DB.
function assetUrl($path){
  if(!$path){
    return null;
  }

  if(preg_match('#^https?://#i', $path)){
    return $path;
  }

  $path = preg_replace('#^/?public/#', '', $path);

  return asset($path);
}

function assetLinkAdmin(){
  return 'public/'.general()->adminTheme;
}

function geoData($type=null,$parent=null,$id=null){

  $data =Country::orderBy('name')->select(['id','type','parent_id','name']);
  if($type){
    $data =$data->where('type',$type);
  }

  if($parent){
    $data =$data->where('parent_id',$parent);
  }

  if($id){
    $data =$data->find($id);
  }else{
    $data =$data->get();
  }
  
  return $data;
}


function shippingCharge($id){
    $shippingCharge =0;

    $datas = general()->outside_metro_area;
    $dataArray = array_filter(explode(',', $datas));
    if(in_array($id, $dataArray)){
        $shippingCharge =general()->outside_metro_charge;
    }else{
        $shippingCharge =general()->inside_dhaka_shipping_charge;
    }
    
    return $shippingCharge;
}

function bn2enNumber ($number){
  $search_array= array("১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০");
  $replace_array= array("1", "2", "3", "4", "5", "6", "7", "8", "9", "0");
  $en_number = str_replace($search_array, $replace_array, $number);

  return $en_number;
}

function en2bnNumber ($number){
  $search_array= array("1", "2", "3", "4", "5", "6", "7", "8", "9", "0");
  $replace_array= array("১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০");
  $en_number = str_replace($search_array, $replace_array, $number);

  return $en_number;
}

function en2bnMonth($month){
  $search_array= array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October","November","December","Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct","Nov","Dec","01", "02", "03", "04", "05", "06", "07", "08", "09", "10","11","12");
  $replace_array= array("জানুয়ারী", "ফেব্রুয়ারী", "মার্চ", "এপ্রিল", "মে", "জুন", "জুলাই", "আগষ্ট", "সেপ্টেম্বর", "অক্টোবর","নভেম্বর","ডিসেম্বর","জানুয়ারী", "ফেব্রুয়ারী", "মার্চ", "এপ্রিল", "মে", "জুন", "জুলাই", "আগষ্ট", "সেপ্টেম্বর", "অক্টোবর","নভেম্বর","ডিসেম্বর","জানুয়ারী", "ফেব্রুয়ারী", "মার্চ", "এপ্রিল", "মে", "জুন", "জুলাই", "আগষ্ট", "সেপ্টেম্বর", "অক্টোবর","নভেম্বর","ডিসেম্বর");
  $en_number = str_replace($search_array, $replace_array, $month);
  return $en_number;
}

function priceFormat($amount=0)
{
  $formatAmount ='';
  $formatAmount = number_format($amount,general()->currency_decimal);
  return $formatAmount;
}

function priceFullFormat($amount=0)
{
  $formatAmount ='';
  $amountFormat = number_format($amount,general()->currency_decimal);
  if(general()->currency_position==0){
    $formatAmount = general()->currency.' '.$amountFormat;
  }else{
     $formatAmount = $amountFormat.' '.general()->currency;
  }
  return $formatAmount;
}

// Invoice grand total: rounded to the nearest whole taka.
function priceRoundFormat($amount=0)
{
  return number_format(round($amount));
}

// Rounded amount in words using the BD system (Crore/Lakh),
// e.g. 6270.4 => "Six Thousand Two Hundred Seventy Taka Only".
function amountInWords($amount=0)
{
  $number = (int) round(abs($amount));
  if($number==0){
    return 'Zero Taka Only';
  }

  return trim(numberToWords($number)).' Taka Only';
}

function numberToWords($n)
{
  $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
    'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
  $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

  if($n < 20){
    return $ones[$n];
  }
  if($n < 100){
    return trim($tens[intdiv($n, 10)].' '.$ones[$n % 10]);
  }
  foreach([[10000000, 'Crore'], [100000, 'Lakh'], [1000, 'Thousand'], [100, 'Hundred']] as [$div, $label]){
    if($n >= $div){
      return trim(numberToWords(intdiv($n, $div)).' '.$label.' '.numberToWords($n % $div));
    }
  }
}

function sendMail($toEmail,$toName,$subject,$datas,$template,$attachments=null){


  try {
      
      Mail::send($template,compact('datas'), function ($message) use ($toEmail,$toName,$subject,$attachments) {
        $message->from(general()->mail_from_address, general()->mail_from_name);
        $message->to($toEmail,$toName)
        ->subject($subject);
        
        if($attachments){
            // Attachments
            foreach ($attachments as $attachment) {
                $message->attach($attachment['path'], [
                    'as' => $attachment['name'],
                    'mime' => $attachment['mime'],
                ]);
            }
        }
    });
   
      return true;
  } catch (Exception $ex) {
      // Debug via $ex->getMessage();
      return false;
  }

}

function sendSMS($to,$msg){
  $userId = general()->sms_username;
  $pass = general()->sms_password;
  $masking = general()->sms_senderid;
  if(general()->sms_type=='Non Masking'){
  $url =general()->sms_url_nonmasking; 
  return "{$url}?username={$userId}&password={$pass}&number={$to}&message={$msg}";
  }else{
  $url =general()->sms_url_masking;
  return "{$url}?username={$userId}&password={$pass}&number={$to}&message={$msg}&senderid={$masking}";
  }
}

function slider($location=null){
  return Attribute::latest()->where('type',1)->where('status','active')->where('location',$location)->first();
}

function menu($location=null){
  return Attribute::latest()->where('type',8)->where('status','active')->where('location',$location)->first();
}

function page($id=null){
  return Post::where('type',0)->find($id);
}

function pageTemplate($template=null){
  return Post::where('type',0)->where('template',$template)->first();
}

// Laravel 13 has its own Image facade, so Intervention is used directly
function imageManager(){
  return ImageManager::usingDriver(GdDriver::class);
}

function uploadFile($file, $src, $srcType, $fileUse, $author = null, $fileStatus = true) {

    // Security: both the extension sent by the browser and the type detected from the
    // file's content must be allowed, so a script can never land in the public folder.
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp', 'pdf', 'docx', 'zip', 'rar', 'mp4', 'webm', 'mov', 'wmv', 'mp3'];
    $realExt = strtolower((string) $file->guessExtension());
    if (!in_array(strtolower($file->getClientOriginalExtension()), $allowed, true)
        || !in_array($realExt, array_merge($allowed, ['qt', 'asf', 'mpga']), true)) {
        abort(422, 'This file type is not allowed.');
    }

    if ($fileStatus) {
        $media = Media::where('src_type', $srcType)->where('use_Of_file', $fileUse)->where('src_id', $src)->first();
    } else {
        $media = null;
    }

    if (!$media) {
        $media = new Media();
    } else {
        if (File::exists($media->file_url)) {
            File::delete($media->file_url);
        }
        if (File::exists($media->file_url_md)) {
            File::delete($media->file_url_md);
        }
        if (File::exists($media->file_url_sm)) {
            File::delete($media->file_url_sm);
        }
        if (File::exists($media->file_url_lg)) {
            File::delete($media->file_url_lg);
        }
    }
    
    $name = basename($file->getClientOriginalName(), '.' . $file->getClientOriginalExtension());
    $fullname = basename($file->getClientOriginalName());
    $ext = strtolower($file->getClientOriginalExtension());
    $size = $file->getSize();
    $mimeType = $file->getMimeType();

    $year = Carbon::now()->format('Y');
    $month = Carbon::now()->format('M');
    $folder = $month . '-' . $year;

    $imgName = time() . '.' . uniqid() . '.' . $ext;
    $path = "medies/" . $folder;
    $fullpath = "public/medies/" . $folder . '/' . $imgName;

    $media->src_type = $srcType;
    $media->use_Of_file = $fileUse;
    $media->src_id = $src;
    $media->file_name = Str::limit($fullname, 250);
    $media->alt_text = Str::limit($name, 250);
    $media->file_rename = Str::limit($imgName, 100);
    $media->file_size = $size;
    $media->mine_type = $mimeType;

    if (in_array(strtolower($ext), ['png', 'jpeg', 'svg', 'gif', 'jpg', 'webp'])) {
        $media->file_type = 1;
    } elseif ($ext == 'pdf') {
        $media->file_type = 2;
    } elseif ($ext == 'docx') {
        $media->file_type = 3;
    } elseif ($ext == 'zip' || $ext == 'rar') {
        $media->file_type = 4;
    } elseif (in_array(strtolower($ext), ['mp4', 'webm', 'mov', 'wmv'])) {
        $media->file_type = 5;
    } elseif ($ext == 'mp3') {
        $media->file_type = 6;
    }

    // ১. মূল ফাইলটি আপলোড করা
    $file->move(public_path($path), $imgName);
    
    $media->file_url = $fullpath;
    $media->file_path = $path;

    // ২. মিডিয়াম সাইজ (file_url_md) জেনারেট করার লজিক
    if ($media->file_type == 1 && strtolower($ext) != 'svg') {
        $originalImagePath = public_path($path . '/' . $imgName);
        
        try {
            $imgInstance = imageManager()->decodePath($originalImagePath);
            
            $width = $imgInstance->width();
            $height = $imgInstance->height();

            $mdImageName = 'md_' . $imgName;
            $mdFullPath = "public/medies/" . $folder . '/' . $mdImageName;
            $savePath = public_path($path . '/' . $mdImageName);

            if ($width > 400 || $height > 400) {
                $imgInstance->scaleDown(400, 400);
            }
            
            // কোয়ালিটি কম্প্রেস করে সেভ করা
            $imgInstance->save($savePath, quality: 65);

            // সফলভাবে সেভ হলে md পাটি বসবে
            $media->file_url_md = $mdFullPath;

        } catch (\Exception $e) {
            // যদি কোনো কারণে ইন্টারভেনশন ইমেজ কাজ না করে, তখন যেন অন্তত বোঝা যায় এবং অরিজিনাল পাথ না বসে
            // চাইলে আপনি লগে এরর দেখতে পারেন: \Log::error($e->getMessage());
            $media->file_url_md = $fullpath; 
        }
    } else {
        $media->file_url_md = $fullpath;
    }

    $media->addedby_id = $author;
    $media->save();

    return $media;
}


function myCouponCheck($totalAmount,$uniqCartPrice){
    
  $total =$totalAmount;
  $message =null;
  $discount =0;
  $status=true;
  $coupon=null;
  
  $cId =Session::get('my_coupon_id');
  
  $coupon =Attribute::latest()->where('type',13)->where('status','active')->where('parent_id',null)
          ->where('id',$cId)
          ->first();

  if(!$coupon){
      $message='Coupon Are Not Found';
      $status =false;
  }else{
      
      
      if($status==true && $coupon->min_shopping && $coupon->min_shopping > $total){
          $message ='Sorry,Your coupon Are Invalid. Please, minimum Shopping '.priceFullFormat($coupon->min_shopping);
          $status =false;
      }

      if($status==true && $coupon->max_shopping && $coupon->max_shopping < $total){
          $message ='Sorry, Your coupon Are Invalid. Because, maximum Shopping '.priceFullFormat($coupon->max_shopping);
          $status =false;
      }

      if($status==true && $coupon->menu_type==1 && $coupon->amounts > $total){
          $message = 'Sorry, Your coupon Are Invalid. Because, Discount Big Amount ('.priceFullFormat($coupon->amounts).') Over Shopping Amount';
          $status =false;
      }

      if($status==true && $coupon->menu_type==0 && $coupon->amounts > 100){
          $status =false;
          $message ='Sorry, your coupon Are Invalid. Because, Discount Can Not Over 100%';

      }
      
      if($status==true){
      
          if($coupon->menu_type==1){
          $discount = $coupon->amounts; 
          }else{
              if($coupon->target==1){
                  $discount =$uniqCartPrice * ($coupon->amounts / 100);
              }else{
                  $discount = $total * ($coupon->amounts / 100);
              }
          }

      }
  }
  
  return compact('discount','message','coupon','status');

}


function myCart($cookie=null){

  $carts = array();
  $cartsProductIds = array();
  $cartsCtgIds = array();
  $shippingZones=array();
  $wlCount = 0;
  $cpCount = 0;
  $cartsCount = 0;
  $shippingCharge = 0;
  $cartTax = 0;
  $couponDisc = 0;
  $grandTotal = 0;
  $cartTotalPrice = 0;
  $shippingActive = null;
  $myCoupon=null;
  $myCouponMessage=null;
  $shippingActiveClass=null;
  $shippingNote =null;
  if( $cookie)
  {
    
    $shippingZones=PostExtra::latest()->where('type',3)->where('id','<>',59)->where('status','active')->where('parent_id',null)->select(['id','name','content','shipping_charge'])->get();
    $shippingZones->map(function($item){
        return $item->shipping_type='1';
    });
    
    $shippingSession =json_decode(Session::get('shippingServiceOptions'));
    $shippingAddress =Session::get('shippingAddres');
    
    if($shippingSession){
        if(isset($shippingSession->shippingServiceOptions)){
            $shippingSession = $shippingSession->shippingServiceOptions;
        }else{
            $shippingSession=array();
        }
    }else{
        $shippingSession=array();
    }
    
    foreach($shippingSession as $ship){
      $shippingZones->push(['id'=>$ship->code,'name'=>$ship->serviceCheckoutName,'content'=>'Company : '.$ship->serviceName,'shipping_charge'=>$ship->totalCost,'shipping_type'=>2]);
        
    }
    
    $checkShippingSelect =Session::get('selectZone');
    if(!$checkShippingSelect){
        if($zoneFF =$shippingZones->first()){
            Session::put('selectZone',['id'=>$zoneFF['id'],'type'=>$zoneFF['shipping_type']]);
        }
    }
    
    
    
    $shippingSelect =Session::get('selectZone');
    if($shippingSelect){
        if($shippingSelect['type']==2){
            $shippingActive = $shippingZones->where('shipping_type',2)->where('id',$shippingSelect['id'])->first();
            $shippingActiveClass='active_2_';
        }else{
            $shippingActive = $shippingZones->where('shipping_type',1)->where('id',$shippingSelect['id'])->first();
            $shippingActiveClass=null;
            $shippingActiveClass='active_1_';
        }
    }
    
    
    $carts = Cart::where('cookie', $cookie)->latest()->select(['id','user_id','product_id','sku_id','cookie','quantity','emi','coupon_id','color','size'])->get();
    $cartsCount=$carts->sum('quantity');
    $uniqCartPrice=0;
    $mci =0;
    if ($mci = Session::get('my_coupon_id')) 
    {
        $myCoupon =Attribute::latest()->where('type',13)->where('status','active')->where('parent_id',null)->where('id',$mci)->first();
    }

    foreach ($carts as $cart) 
        {
            if($cart->product){
                $cartTotalPrice += $cart->subtotal();
            }else{
                $cart->delete();  
            }
            
            unset($cart->product);
        }
    
    $wlCount = WishList::where('cookie',$cookie)->where('type',0)->count();
            
    $cpCount = WishList::where('cookie',$cookie)->where('type',2)->count();
    
    // Shipping Charge
    $shippingCharge=0;
    // Shipping Charge
    if($shippingActive){
        $shippingCharge=$shippingActive['shipping_charge'];
        $shippingActiveClass.=$shippingActive['id'];
        
        if(isset($shippingActive['name'])){
          $shippingNote.=$shippingActive['name'];
      }
      if(isset($shippingActive['shipping_charge'])){
          if($shippingActive['shipping_charge'] > 0){
              $shippingNote.=' | Fee- '.priceFullFormat($shippingActive['shipping_charge']);
          }
      }
      if(isset($shippingActive['shipping_type']) && isset($shippingActive['content'])){
          if($shippingActive['shipping_type']==2){
              $shippingNote.=' | Company: Pack And Send';
          }else{
              $shippingNote.=' | '.$shippingActive['content'];
          }
      }
        
    }

    
    // Coupon Apply
    $couponData = myCouponCheck($cartTotalPrice,$uniqCartPrice);
    
    if ($couponData)
    {
        $couponDisc=$couponData['discount'];
        $myCouponMessage=$couponData['message'];
    }
            
    //Tax Charge
    $cartTax =0;
    
    if(general()->tax_status==2){
      $cartTax =  ($cartTotalPrice*general()->tax)/100;
    }
    
    $grandTotal = $cartTotalPrice + $shippingCharge + $cartTax - $couponDisc;
    
  }



  return compact('carts','cartTotalPrice','wlCount','cpCount','cartsCount','shippingZones','shippingActiveClass','shippingActive','shippingNote','shippingAddress','shippingCharge','cartTax','couponDisc','myCoupon','myCouponMessage','grandTotal');

}
