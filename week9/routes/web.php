<?php

use App\Support\ShiftPlatformData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SHIFT Platform (Week 9 Laravel Foundation)
|--------------------------------------------------------------------------
|
| Route utama '/' menampilkan halaman utama SHIFT (resources/views/shift.blade.php)
| dengan desain dan katalog layanan yang diadaptasi dari Week 7.
|
*/

$renderShiftHome = function (Request $request) {
    $shift = new ShiftPlatformData();

    $category = strtolower(trim((string) $request->query('category', 'all')));
    if (!in_array($category, ['all', 'moving', 'cleaning'])) {
        $category = 'all';
    }

    $filteredServices = $shift->getServicesByCategory($category);

    return view('shift', [
        'shift'             => $shift,
        'profile'           => $shift->getProfile(),
        'services'          => $filteredServices,
        'fleetSpecs'        => $shift->getFleetSpecs(),
        'trustBadges'       => $shift->getTrustBadges(),
        'whyChooseFeatures' => $shift->getWhyChooseFeatures(),
        'selectedCategory'  => $category,
        'totalServices'     => count($filteredServices),
    ]);
};

Route::get('/', $renderShiftHome)->name('shift.home');
Route::get('/index.html', $renderShiftHome);
