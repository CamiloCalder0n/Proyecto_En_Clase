<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return "Show products";
    }

    public function create(){
        return "Form to create product";
    }

    public function show($idProduct){
        return "Detail of product: $idProduct";
    }
}
