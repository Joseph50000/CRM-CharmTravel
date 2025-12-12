<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function addInvoice()
    {
        return view('pages.invoice.addNew');
    }

    public function listInvoice()
    {
        return view('pages.invoice.list');
    }

    public function editInvoice()
    {
        return view('pages.invoice.edit');
    }

    public function showInvoice()
    {
        return view('pages.invoice.show');
    }
}
