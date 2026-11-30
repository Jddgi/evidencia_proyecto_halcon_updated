<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', function () {

    return redirect('/login');

});

Route::get('/track-order', function () {

    return view('welcome');

});

Route::get('/register-employee', [App\Http\Controllers\EmployeeController::class, 'create']);
Route::post('/employees/store', [App\Http\Controllers\EmployeeController::class, 'store']);

Auth::routes();
Route::get('/home', [HomeController::class, 'index'])
    ->name('home');


Route::get('/employees', [App\Http\Controllers\EmployeeController::class, 'index']);

Route::get('/employees/{id}/edit', [App\Http\Controllers\EmployeeController::class, 'edit']);

Route::post('/employees/{id}/update', [App\Http\Controllers\EmployeeController::class, 'update']);

Route::get('/sales/create-order', [App\Http\Controllers\SalesController::class, 'createOrder']);

Route::post('/sales/store-order', [App\Http\Controllers\SalesController::class, 'storeOrder']);

Route::get('/sales/manage-orders', [App\Http\Controllers\SalesController::class, 'manageOrders']);

Route::get('/purchasing/materials', [App\Http\Controllers\PurchasingController::class, 'materials']);

Route::get('/purchasing/requests', [App\Http\Controllers\PurchasingController::class, 'requests']);

Route::get('/purchasing/suppliers', [App\Http\Controllers\PurchasingController::class, 'suppliers']);

Route::get('/warehouse/prepare', [App\Http\Controllers\WarehouseController::class, 'prepare']);

Route::get('/warehouse/packaging', [App\Http\Controllers\WarehouseController::class, 'packaging']);

Route::get('/warehouse/shipment', [App\Http\Controllers\WarehouseController::class, 'shipment']);

Route::get('/route/deliveries', [App\Http\Controllers\RouteController::class, 'deliveries']);

Route::get('/route/evidence', [App\Http\Controllers\RouteController::class, 'evidence']);

Route::get('/route/completed', [App\Http\Controllers\RouteController::class, 'completed']);

Route::get('/sales/orders/{id}', [App\Http\Controllers\SalesController::class, 'showOrder']);

Route::get('/sales/orders/{id}/edit', [App\Http\Controllers\SalesController::class, 'editOrder']);

Route::post('/sales/orders/{id}/update', [App\Http\Controllers\SalesController::class, 'updateOrder']);

Route::post('/sales/orders/{id}/delete', [App\Http\Controllers\SalesController::class, 'deleteOrder']);

Route::get('/sales/deleted-orders', [App\Http\Controllers\SalesController::class, 'deletedOrders']);

Route::post('/sales/orders/{id}/restore', [App\Http\Controllers\SalesController::class, 'restoreOrder']);

Route::post('/warehouse/orders/{id}/start-preparation', [App\Http\Controllers\WarehouseController::class, 'startPreparation']);

Route::post('/warehouse/orders/{id}/request-purchasing', [App\Http\Controllers\WarehouseController::class, 'requestPurchasing']);

Route::get('/purchasing/request/{id}', [App\Http\Controllers\PurchasingController::class, 'createRequest']);

Route::post('/purchasing/request/{id}/store', [App\Http\Controllers\PurchasingController::class, 'storeRequest']);

Route::get(
    '/purchasing/order/{id}/edit-status',
    [App\Http\Controllers\PurchasingController::class, 'editStatus']
);

Route::post(
    '/purchasing/order/{id}/update-status',
    [App\Http\Controllers\PurchasingController::class, 'updateStatus']
);

Route::get(
    '/warehouse/order/{id}/edit-status',
    [App\Http\Controllers\WarehouseController::class, 'editStatus']
);

Route::post(
    '/warehouse/order/{id}/update-status',
    [App\Http\Controllers\WarehouseController::class, 'updateStatus']
);

Route::get(
    '/route/order/{id}/edit-status',
    [App\Http\Controllers\RouteController::class, 'editStatus']
);

Route::post(
    '/route/order/{id}/update-status',
    [App\Http\Controllers\RouteController::class, 'updateStatus']
);

Route::post(
    '/route/order/{id}/delivered',
    [App\Http\Controllers\RouteController::class, 'markDelivered']
);

Route::post(
    '/route/order/{id}/update-status',
    [App\Http\Controllers\RouteController::class, 'updateStatus']
);