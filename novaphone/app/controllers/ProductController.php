<?php
class ProductController extends Controller
{
    public function index()
    {
        $products = (new Product())->getAll();
        return $this->view('client.products.index', compact('products'));
    }
}