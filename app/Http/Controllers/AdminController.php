<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\User;
use App\Models\Komentar;

class AdminController extends Controller
{

public function dashboard()
{

$totalProduk = Produk::count();
$totalUser = User::count();
$totalKomentar = Komentar::count();

return view('admin.dashboard',compact('totalProduk','totalUser','totalKomentar'));

}
}
