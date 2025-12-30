<?php

namespace App\Http\Controllers;
//namespace App\Http\Controllers\Auth;
use Illuminate\Support\Facades\Auth;
use App\Models\EStore\AssignProductAttribute;
use App\Models\EStore\Cart;
use App\Models\EStore\User;
use App\Models\General;
use App\Models\Package;
use App\Models\State;
use App\Models\Citie;
use App\Models\Country;
use App\Models\UserPersonalDetail;
use App\Models\UserWallet;
use App\Models\EStore\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use DB;
//use Illuminate\Auth\Events\Registered;
use App\Models\EStore\Product;
use Redirect;
use App\Models\Transpin;

class CartController extends Controller
{

/**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */


public function fetchState(Request $request)
{
        $data['state'] = State::where("country_id", $request->country_id)->orderBy('name','asc')
        ->get(["name", "id"]);
        //return $data['cities'];                        
        return response()->json($data);
}

  public function fetchCity(Request $request)
{
        $data['cities'] = Citie::where("state_id", $request->state_id)->orderBy('name','asc')
                                    ->get(["name","id"]);
        //return $data['cities'];                        
        return response()->json($data);
}


 public function check_unused_pin(Request $request)
    {
        $pin_code=$request->pin_code;
        $type=$request->type;
        //'allot_uid'=>Auth::user()->id,
        $pins=Transpin::where(['pin_code'=>$pin_code,'status'=>0,'type'=>$type])->first();
        if(!empty($pins)){
            return "<b class='text-success' style='margin-bottom:20px;margin-top:10px'>Valid pin</b>";
        }else{
            return "<b class='text-danger' style='margin-bottom:20px;margin-top:10px'>Invalid pin</b>";
        }
    }



   public function addToCart(Request $request)
    {
      
      
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer',
            'quantity'  => 'required|numeric|gt:0'
        ]);


        if($validator->fails()) {
            return response()->json($validator->errors());
        }

        $product = Product::findOrFail($request->product_id);
        $user_id = auth()->user()->id??null;

        $attributes     = AssignProductAttribute::where('product_id', $request->product_id)->distinct('product_attribute_id')->with('productAttribute')->get(['product_attribute_id']);

        if ($attributes->count() > 0) {
            $count = $attributes->count();
            $validator = Validator::make($request->all(), [
                'attributes' => "required|array|min:$count"
            ],[
                'attributes.required' => 'Product variants must be selected',
                'attributes.min' => 'All product variants must be selected'
            ]);
        }

        if($validator->fails()) {
            return response()->json($validator->errors());
        }

        $selected_attr = [];

        $s_id = session()->get('session_id');
        if ($s_id == null) {
            session()->put('session_id', uniqid());
            $s_id = session()->get('session_id');
        }

        $selected_attr = $request['attributes']??null;

        if($selected_attr != null){
            sort($selected_attr);
            $selected_attr = (json_encode($selected_attr));
        }

        if($user_id != null){
            $cart = Cart::where('user_id', $user_id)->where('product_id', $request->product_id)->where('attributes', $selected_attr)->first();
        }else{
            $cart = Cart::where('session_id', $s_id)->where('product_id', $request->product_id)->where('attributes', $selected_attr)->first();
        }

        //Check Stock Status
        if($product->track_inventory){
            $stock_qty = showAvailableStock($request->product_id, $selected_attr);
            if($request->quantity > $stock_qty){
                return response()->json(['error' => 'Sorry your requested amount of quantity is not available in our stock']);
            }
        }

        if($cart) {
            $cart->quantity  += $request->quantity;

            if(isset($stock_qty) && $cart->quantity > $stock_qty){
                return response()->json(['error' => 'Sorry, You have already added maximum amount of stock']);
            }

            $cart->save();
        }else {
            $cart = new Cart();
            $cart->user_id    = auth()->user()->id??null;
            $cart->session_id = $s_id;
            $cart->attributes = json_decode($selected_attr);
            $cart->product_id = $request->product_id;
            $cart->quantity   = $request->quantity;
            $cart->save();
          
        }
          
    
       return response()->json(['success'=>'Added to Cart']);
      
    }

    public function getCart()
    {

        $subtotal = 0;
        $user_id    = auth()->user()->id??null;
        if($user_id != null){
            $total_cart = Cart::where('user_id', $user_id)
            ->with(['product','product.offer'])
            ->whereHas('product', function($q){
                return $q->whereHas('categories')->whereHas('brand');
            })
            ->orderBy('id', 'desc')
            ->get();

            if($total_cart->count() > 3){
                $latest = $total_cart->sortByDesc('id')->take(3);
            }else{
                $latest = $total_cart;
            }

        }else{
            $s_id       = session()->get('session_id');
            $total_cart = Cart::where('session_id', $s_id)
            ->with(['product','product.offer'])
            ->whereHas('product', function($q){
                return $q->whereHas('categories')->whereHas('brand');
            })
            ->orderBy('id', 'desc')
            ->get();
            if($total_cart->count() >3){
                $latest = $total_cart->sortByDesc('id')->take(3);
            }else{
                $latest = $total_cart;
            }
        }
        
        if($total_cart->count() > 0){

            foreach($total_cart as $tc){

                if($tc->attributes != null){
                    $s_price = priceAfterAttribute($tc->product, $tc->attributes);
                }else{
                    if(optional($tc->product)->offer){
                        
                        if(!empty(Auth::user())){
                             $s_price = $tc->product->base_price - calculateDiscount($tc->product->offer->activeOffer->amount, $tc->product->offer->activeOffer->discount_type, $tc->product->base_price);
                        }else{
                             $s_price = $tc->product->mrp - calculateDiscount($tc->product->offer->activeOffer->amount, $tc->product->offer->activeOffer->discount_type, $tc->product->mrp);
                        }
                       
                    }
                    else
                    {
                         if(!empty(Auth::user())){
                             $s_price = $tc->product->base_price;
                        }else{
                             $s_price = $tc->product->mrp;
                        }
                       
                    }
                }
                $subtotal += $s_price * $tc->quantity;
            }
        }

        $more           = $total_cart->count() - count($latest);
        $empty_message  = 'No product in your cart';
        $coupon         = null;

        if(session()->has('coupon')){
           $coupon = session('coupon');
        }

        return view(activeTemplate() . 'partials.cart_items', ['data' => $latest, 'subtotal' => $subtotal, 'empty_message'=>$empty_message, 'more'=>$more, 'coupon'=>$coupon]);
    }

    public function getCartTotal()
    {
        $subtotal = 0;
        $user_id    = auth()->user()->id??null;
        if($user_id != null){
            $total_cart = Cart::where('user_id', $user_id)
            ->with(['product','product.offer'])
            ->whereHas('product', function($q){
                return $q->whereHas('categories')->whereHas('brand');
            })
            ->get();

        }else{
            $s_id       = session()->get('session_id');
            $total_cart = Cart::where('session_id', $s_id)
            ->with(['product','product.offer'])
            ->whereHas('product', function($q){
                return $q->whereHas('categories')->whereHas('brand');
            })
            ->get();
        }
        return $total_cart->count();
    }

    public function shoppingCart()
    {
        $user_id    = auth()->user()->id??null;
        if($user_id != null){
            $data = Cart::where('user_id', $user_id)->with(['product', 'product.stocks', 'product.categories' ,'product.offer'])
            ->whereHas('product', function($q){
                return $q->whereHas('categories')->whereHas('brand');
            })
            ->orderBy('id', 'desc')
            ->get();

        }
        else
        {
            $gnl = General::first();
            $s_id       = session()->get('session_id');
            $data = Cart::where('session_id', $s_id)
            ->with(['product', 'product.stocks', 'product.categories' ,'product.offer'])
            ->whereHas('product', function($q){
                return $q->whereHas('categories')->whereHas('brand');
            })
            ->orderBy('id', 'desc')
            ->get();
            //$user_id = User::where('username',$s_id)->first();

            //dd($s_id);


            // if(!empty($user_id))
            // {
            //    $user = $user_id; 
            // }
            // else
            // {
            //    $user = new User(); 
            // }
           
            // $user->password = $s_id;
            // $user->password = Hash::make($s_id);
            // $user->username = $s_id;
            
            // $user->status = 1;
            // $user->email_verified = $gnl->email_verified ? 0 : 1;
            // $user->smsv = $gnl->smsv ? 0 : 1;
            // $user->user_role = 1;
            // $user->save();
            // // Cart::where('session_id',$s_id)->update(['user_id' => $user->id]);
            // $credentials=['username'=>$user->username,'password'=>$user->password];
           
        }
        $page_title     = 'My Cart';
        $empty_message  = 'Cart is empty';

        return view(activeTemplate() . 'cart', compact('page_title', 'data', 'empty_message'));
    }
    public function registered()
    {
        return redirect()->route('user.home');
    }
    public function updateCartItem(Request $request, $id)
    {
        if(session()->has('coupon')){
            return response()->json(['error' => 'You have applied a coupon on your cart. If you want to delete any item form your cart please remove the coupon first.']);
        }

        $cart_item = Cart::findorFail($id);

        $attributes = $cart_item->attributes??null;
        if($attributes !==null){
            sort($attributes);
            $attributes = json_encode($attributes);
        }
        if($cart_item->product->show_in_frontend && $cart_item->product->track_inventory){
            $stock_qty  = showAvailableStock($cart_item->product_id, $attributes);

            if($request->quantity > $stock_qty){
                return response()->json(['error' => 'Sorry! your requested amount of quantity is not available in our stock', 'qty'=>$stock_qty]);
            }
        }

        if($request->quantity == 0){
            return response()->json(['error' => 'Quantity must be greater than  0']);
        }
        $cart_item->quantity = $request->quantity;
        $cart_item->save();
        return response()->json(['success' => 'Quantity updated']);
    }

    public function removeCartItem($id){

        if(session()->has('coupon')){
            return response()->json(['error' => 'You have applied a coupon on your cart. If you want to delete any item form your cart please remove the coupon first.']);
        }


        $cart_item = Cart::findorFail($id);
        $cart_item->delete();
        return response()->json(['success' => 'Item Deleted Successfully']);
    }

    public function checkout()  
    {

        if(empty(Auth::user()->id)){
            return redirect('guestcheckout');
            exit();
        }else{
        $user_id    = auth()->user()->id??null; 
        //echo "checkout";die;
          $shipping_methods = ShippingMethod::where('status', 1)->get();

          $shipping_charge=$shipping_methods[0]->charge;
            $allDealers = User::allDealers()->get();
            $profile = UserPersonalDetail::where('user_id',$user_id)->first();
            $wallet = UserWallet::where('user_id',$user_id)->first();
            $qr = DB::table('qr')->first();
            $page_title = 'Checkout';
            $sponsor_id = '';
        if($user_id != null){
            if($user_id){
             $data = Cart::where('user_id', $user_id)->get();
            }else{
                $data = Cart::where('session_id', session('session_id'))->get();
            }
            if($data->count() == 0){
                $notify[] = ['success', 'No product in your cart'];
                return back()->withNotify($notify);
            }
          
            // dd(activeTemplate());
          //  return view(activeTemplate() . 'checkout', compact('page_title', 'shipping_methods','data','allDealers','qr'));
        
        }
        else
        {
            $s_id       = session()->get('session_id');
            $data = Cart::where('session_id', session('session_id'))->get();

             //->orderBy('id', 'desc')
            // ->get();
            $user_id = User::where('username',$s_id)->first();
          
             if($data->count() == 0){
                $notify[] = ['success', 'No product in your cart'];
                return back()->withNotify($notify);
            }
           //  dd([$data,$s_id]);
           // Auth::login($user_id);
           
           
           
           
         } 
               $cart_detail=array(
                'subtotal'=>0,
                'total_pv'=>0,
                'total'=>0,
                'shipping_charge'=>$shipping_charge
               );

         foreach($data as $d){
           $cart_detail['subtotal']+=$d->product->base_price*$d->quantity;
           $cart_detail['total_pv']+=$d->product->pv*$d->quantity;
           $cart_detail['total']+=$d->product->base_price*$d->quantity;
         }
      
         $cart_detail['total']=  $cart_detail['total']+$shipping_charge;


          return view(activeTemplate() . 'checkout', compact('page_title', 'shipping_methods','data','cart_detail','allDealers','qr','sponsor_id','profile','wallet'));  
        }
    }



   

    public function buypackage($id)  
    {
        $user_id    = auth()->user()->id??null; 
         $package_id=decrypt($id);
        $shipping_methods = ShippingMethod::where('status', 1)->get();
        $qr = DB::table('qr')->first();
        $page_title = 'Checkout';
        $sponsor_id = '';
        $pack = Package::where(['id'=> $package_id,'status'=>1])->first();            
        if(empty($pack)){
            $notify[] = ['error', 'No product available'];
            return back()->withNotify($notify);
        } 
       
        return view(activeTemplate() . 'buypackage', compact('page_title', 'shipping_methods','pack'));  
       // return view(activeTemplate() . 'buypackage', compact('page_title', 'shipping_methods','pack'));  
        
    }





    

}
