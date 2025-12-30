<?php

namespace App\Http\Controllers\Admin\Package;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Package;
use App\Models\LendingLog;
use App\Models\PackageInvestment;
use App\Models\TokenSetting;
use App\Models\Product;
use App\Models\Round;
use App\Models\User;
use DataTables;

class PackageController extends Controller
{
  //
  public function __construct()
  {
    $this->middleware('auth');
  }
  public function add_package($id = "")
  {


    $data['page_title'] = 'Add New Package';
    $data['pack'] = "";
    if (!empty($id)) {
      $data['pack'] = Package::where('id', $id)->first();
    }

    $data['pack'];

   
    return view('manage.admin.package.add', $data);
  }
  public function package_list()
  {
    $data['page_title'] = 'Package List';
    $data['packages'] = Package::orderBy('id', 'asc')->get();
    // echo $data['packages']->count();die;
    //  dd($data);
    return view('manage.admin.package.index', $data);
  }
  public function get_activations(Request $request)
  {
    $list = LendingLog::join('users', 'users.id', 'lending_logs.user_id')->select('lending_logs.*', 'users.username', 'users.email', 'users.status', 'users.is_block', 'users.is_suspend', 'users.phone_no');
    // echo "<pre>";
    // print_r($request->all());
    if (!empty($request->uname)) {
      //$list->where('id',$request->user_id);
      $keyword = $request->uname;
      $list->where('users.username', $keyword)->orWhere('users.email', $keyword)->orWhere('users.phone_no', $keyword);
    }
    if (!empty($request->package_id)) {
      $list->where('lending_logs.package_id', $request->package_id);
    }
    if (isset($request->status) && $request->status != '') {
      if ($request->status == 1) {
        $list->where('users.status', $request->status);
      } else if ($request->status == 0) {
        $list->where('users.status', $request->status);
      } elseif ($request->status == 2) {
        $list->where('users.is_block', 'yes');
      } elseif ($request->status == 3) {
        $list->where('users.is_suspend', 'yes');
      }
    }
    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('lending_logs.id', 'desc');
      })
      ->addIndexColumn()
      ->addColumn('full_name', function ($row) {
        return getUserFullName($row->user_id);
      })
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }
  public function package_purchase_list(Request $request)
  {
    $data['page_title'] = 'User Activations';
    $data['packages'] = Package::orderBy('id', 'asc')->get();

    return view('manage.admin.package.history', $data);
  }
  public function save(Request $request)
  {


    $success = false;
    $url = '';
    $msg = '';
    $request->validate(
      [
        'title' => 'required',
         'referral_bonus' => 'required',
        'levelbonus' => 'required',
     
        'price' => 'required|numeric',
         'capping'=>'required',
        'image' => 'image|mimes:jpeg,png,jpg|max:2048',
        //'level_percentage'=>'required'
      ],
      [

       
        'title.required' => 'Product name is required',

        'price.required' => 'Product price rquired',
        'price.numeric' => 'Price should be numeric value',
        'cost_price.required' => 'Original  price rquired',
        'cost_price.numeric' => 'Original price should be numeric value',
       
        //'level_percentage.required'=>'Please add matching bonus level wise'
      ]



    );

    $total_per = 0;

    if (!empty($request->level_percentage)) {
      $total_per = array_sum($request->level_percentage);
      $level_per = $request->level_percentage;
    } else {

      $lper[] = 0;
      $level_per = NULL;
    }


    if ($total_per > $request->level_bonus) {
      $msg = "Levels % is greater than matching bonus";
    } elseif ($total_per < $request->level_bonus) {
      $msg = "Levels % is less than matching bonus";
    } else {

      $slug1 = Str::slug($request->title);
      $count = Package::whereRaw("slug RLIKE '^{$slug1}(-[0-9]+)?$'")->count();
      $slug = $count && $count > 1 ? "{$slug1}-{$count}" : $slug1;
      if (!empty($request->id)) {
        $package = Package::where('id', $request->id)->first();
        $package->title = $request->title;
        $package->slug = $slug;
      //  $package->pairing_bonus = $request->pairing_bonus;
        $package->referral_bonus = $request->referral_bonus;
        $package->level_bonus = $request->levelbonus;
       // $package->cost_price = $request->cost_price;
        $package->price = $request->price;
       // $package->items = json_encode($request->items);
       // $package->pv = $request->pv;
       // $package->level_percentage = json_encode($level_per);
       // $package->description = $request->description;
        $package->capping=$request->capping;
        $package->status = $request->status;
        if ($request->file('image')) {
          $path = public_path('uploads/package/');
          $link = $path . $package->image;
          if (file_exists($link)) {
            @unlink($link);
          }
          $image = time() . '.' . $request->image->extension();
          $request->image->move(public_path('uploads/package'), $image);
          $package->image = $image;
        }
        $save = $package->save();
        $msg = "Package updated successfully.";
      } else {
        $package = new Package();
        $package->title = $request->title;
        $package->slug = $slug;
        // $package->pairing_bonus = $request->pairing_bonus;
        // $package->referral_bonus = $request->referral_bonus;
        // $package->level_bonus = $request->level_bonus;
        // $package->cost_price = $request->cost_price;
        $package->price = $request->price;
        // $package->items = json_encode($request->items);
        // $package->pv = $request->pv;
        // $package->level_percentage = json_encode($level_per);
        // $package->description = $request->description;
         $package->capping=$request->capping;
        $package->status = $request->status;

        if ($request->file('image')) {
          $image = time() . '.' . $request->image->extension();
          $request->image->move(public_path('uploads/package'), $image);
          $package->image = $image;
        }
        $save = $package->save();
        $msg = "Package added successfully.";
      }
      if ($save) {
        $success = true;
        $url = url("admin/minting/packages");
      } else {
        $msg = "Server busy please try later";
      }
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }
  public function del_pack_feature(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';
    if (!empty($request->pid)) {
      $index = $request->index;
      $package = Package::where('id', $request->pid)->first();

      $items_qty = json_decode($package->items)->qty;
      $items_pid = json_decode($package->items)->pid;

      unset($items_qty[$index]);
      unset($items_pid[$index]);

      $items['qty'] = $items_qty;
      $items['pid'] = $items_pid;
      //echo json_encode($items);

      $package->items = json_encode($items);
      $package->save();
      $success = true;
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }


  public function del_pack_level(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';
    if (!empty($request->pid)) {
      $index = $request->index;
      $package = Package::where('id', $request->pid)->first();
      $level_percentage = json_decode($package->level_percentage);
      unset($level_percentage[$index]);
      $items = $level_percentage;
      $package->level_percentage = json_encode($items);
      $package->save();
      $success = true;
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }




  public function add_investment_package($id = "")
  {


    $data['page_title'] = 'Add New Investment Package';
    $data['pack'] = "";
    if (!empty($id)) {
      $data['pack'] = PackageInvestment::where('id', $id)->first();
    }


    return view('manage.admin.package.add_investment_package', $data);
  }


  public function package_investment_save(Request $request)
  {


    $success = false;
    $url = '';
    $msg = '';
    $request->validate(
      [
        'title' => 'required',
        
        'price' => 'required|numeric',
      
        'image' => 'image|mimes:jpeg,png,jpg|max:2048',
        //'level_percentage'=>'required'
      ],
      [        
        'title.required' => 'Product name is required',
        'price.required' => 'Product price rquired',
        'price.numeric' => 'Price should be numeric value',

      ]

    );

    $total_per = 0;


  
      if (!empty($request->id)) {
        $package = PackageInvestment::where('id', $request->id)->first();
        $package->title = $request->title;
   
  
        $package->price = $request->price;

     
    
        $package->status = $request->status;
        if ($request->file('image')) {
          $path = public_path('uploads/package/');
          $link = $path . $package->image;
          if (file_exists($link)) {
            @unlink($link);
          }
          $image = time() . '.' . $request->image->extension();
          $request->image->move(public_path('uploads/package'), $image);
          $package->image = $image;
        }
        $save = $package->save();
        $msg = "Package updated successfully.";
      } else {
        $package = new PackageInvestment();
        $package->title = $request->title;
      
        $package->price = $request->price;
        
        $package->status = $request->status;

        if ($request->file('image')) {
          $image = time() . '.' . $request->image->extension();
          $request->image->move(public_path('uploads/package'), $image);
          $package->image = $image;
        }
        $save = $package->save();
        $msg = "Package added successfully.";
      }
      if ($save) {
        $success = true;
        $url = url("admin/investment_package_list");
      } else {
        $msg = "Server busy please try later";
      }
    
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }

  public function investment_package_list()
  {
    $data['page_title'] = 'Investment Package List';
    $data['packages'] = PackageInvestment::orderBy('id', 'asc')->get();
   
    return view('manage.admin.package.investment_package_list', $data);
  }

    public function add_round($id = "")
  {


    $data['page_title'] = 'Add New Round';
    $data['round'] = "";
    if (!empty($id)) {
      $data['round'] = Round::where('id', $id)->first();
    }

    $data['round'];
    return view('manage.admin.round.add', $data);
  }


  public function round_list()
  {
    $data['page_title'] = 'Round List';
    $data['round'] = Round::orderBy('id', 'asc')->get();
    // echo $data['packages']->count();die;
    //  dd($data);
    return view('manage.admin.round.index', $data);
  }


public function round_save(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';
    $request->validate(
      [
        'name' => 'required',
        // 'title' => 'required|regex:/^[a-zA-ZÑñ\s]+$/',
        // 'roi' => 'required|numeric',
        'token_price' => 'required|numeric',
         'token_supply'=>'required',
        'icon' => 'required',
        //'level_percentage'=>'required'
      ]
    );

    $total_per = 0;
 
      
      if (!empty($request->id)) {
        $round = Round::where('id', $request->id)->first();
        $round->name = $request->name;
        $round->token_price = $request->token_price;
        $round->token_supply=$request->token_supply;
        $round->status = $request->status;
        $round->icon = $request->icon;
        $save = $round->save();
        $msg = "Round updated successfully.";
      } else {
        $round = new Round();
        $round->name = $request->name;
        $round->token_price = $request->token_price;
        $round->token_supply=$request->token_supply;
        $round->status = $request->status;
        $round->icon = $request->icon;
        $save = $round->save();
        $msg = "Round added successfully.";
      }
      if ($save) {
        $success = true;
        $url = route("round_list");
      } else {
        $msg = "Server busy please try later";
      }
 
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }

}
