<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group([ 'namespace' => 'App\Http\Controllers\Admin', 'prefix' => 'admin-panel' ], function(){
        
    // login routes
    Route::get('/', 'AuthController@login');
    Route::get('login', 'AuthController@login')->name('admin/login');
    Route::post('login', 'AuthController@check_login')->name('admin/check-login');
    
    Route::group(['middleware' => ['adminLogin', 'limitReq']],function(){
        
        Route::get('get/cities', 'HomeController@cities')->name('get/cities');
        Route::get('get/slides', 'HomeController@slides')->name('get/slides');
        Route::get('get/contestsTypes', 'HomeController@contestsTypes')->name('get/contestsTypes');
        Route::get('get/occasionsTypes', 'HomeController@occasionsTypes')->name('get/occasionsTypes');
        Route::get('get/prizeTypes', 'HomeController@prizeTypes')->name('get/prizeTypes');
        Route::get('get/users', 'HomeController@users')->name('get/users');
        
        Route::get('/home', 'HomeController@home')->name('admin/index');
        Route::get('logout', 'AuthController@logout')->name('admin/logout');

        // admin routes
        Route::get('admins/info', 'AdminController@info')->name('admin/admins/info');
        Route::post('admins/info-update', 'AdminController@info_update')->name('admin/admins/info-update');
        Route::post('admins/change-password', 'AdminController@change_password')->name('admin/admins/change-password');
        
        Route::get('admins/index/{offset?}/{limit?}', 'AdminController@index')->name('admin/admins/index');
        Route::get('admins/create', 'AdminController@create')->name('admin/admins/create');
        Route::post('admins/create', 'AdminController@store')->name('admin/admins/store');
        Route::get('admins/activate', 'AdminController@activate')->name('admin/admins/activate');
        Route::get('admins/delete', 'AdminController@delete')->name('admin/admins/delete');
        Route::post('admins/pagination/{offset?}/{limit?}', 'AdminController@pagination')->name('admin/admins/pagination');
        Route::post('admins/search', 'AdminController@search')->name('admin/admins/search');
        Route::post('admins/search/byColumn', 'AdminController@searchByColumn')->name('admin/admins/search/byColumn'); 
        Route::get('admins/archives/{offset?}/{limit?}', 'AdminController@archives')->name('admin/admins/archives');
        Route::get('admins/back', 'AdminController@back')->name('admin/admins/back');
        Route::post('admins/pagination/archives/{offset?}/{limit?}', 'AdminController@archivesPagination')->name('admin/admins/pagination/archives');
        Route::post('admins/search/archives', 'AdminController@archivesSearch')->name('admin/admins/search/archives');
        Route::post('admins/search/byColumn/archives', 'AdminController@archivesSearchByColumn')->name('admin/admins/search/byColumn/archives');

        
          
        // user routes
        Route::get('users/index/{offset?}/{limit?}', 'UserController@index')->name('admin/users/index');
        Route::get('users/create', 'UserController@create')->name('admin/users/create');
        Route::post('users/create', 'UserController@store')->name('admin/users/store');
        Route::get('users/edit/{id?}', 'UserController@edit')->name('admin/users/edit');
        Route::post('users/edit/{id}', 'UserController@update')->name('admin/users/update');
        Route::get('users/activate', 'UserController@activate')->name('admin/users/activate');
        Route::get('users/delete', 'UserController@delete')->name('admin/users/delete');
        Route::post('users/pagination/{offset?}/{limit?}', 'UserController@pagination')->name('admin/users/pagination');
        Route::post('users/search', 'UserController@search')->name('admin/users/search');
        Route::post('users/search/byColumn', 'UserController@searchByColumn')->name('admin/users/search/byColumn');
        Route::get('users/archives/{offset?}/{limit?}', 'UserController@archives')->name('admin/users/archives');
        Route::get('users/back', 'UserController@back')->name('admin/users/back');
        Route::post('users/pagination/archives/{offset?}/{limit?}', 'UserController@archivesPagination')->name('admin/users/pagination/archives');
        Route::post('users/search/archives', 'UserController@archivesSearch')->name('admin/users/search/archives');
        Route::post('users/search/byColumn/archives', 'UserController@archivesSearchByColumn')->name('admin/users/search/byColumn/archives');
        Route::post('users/export/excel', 'UserController@exportExcel')->name('admin/users/export/excel');

        // family suggestions routes
        Route::get('familySuggestions/index/{offset?}/{limit?}', 'FamilySuggestionController@index')->name('admin/familySuggestions/index');

        
          
        // city routes
        Route::get('cities/index/{offset?}/{limit?}', 'CityController@index')->name('admin/cities/index');
        Route::get('cities/create', 'CityController@create')->name('admin/cities/create');
        Route::post('cities/create', 'CityController@store')->name('admin/cities/store');
        Route::get('cities/edit/{id?}', 'CityController@edit')->name('admin/cities/edit');
        Route::post('cities/edit/{id}', 'CityController@update')->name('admin/cities/update');
        Route::get('cities/activate', 'CityController@activate')->name('admin/cities/activate');
        Route::get('cities/delete', 'CityController@delete')->name('admin/cities/delete');
        Route::post('cities/pagination/{offset?}/{limit?}', 'CityController@pagination')->name('admin/cities/pagination');
        Route::post('cities/search', 'CityController@search')->name('admin/cities/search');
        Route::post('cities/search/byColumn', 'CityController@searchByColumn')->name('admin/cities/search/byColumn');
        Route::get('cities/archives/{offset?}/{limit?}', 'CityController@archives')->name('admin/cities/archives');
        Route::get('cities/back', 'CityController@back')->name('admin/cities/back');
        Route::post('cities/pagination/archives/{offset?}/{limit?}', 'CityController@archivesPagination')->name('admin/cities/pagination/archives');
        Route::post('cities/search/archives', 'CityController@archivesSearch')->name('admin/cities/search/archives');
        Route::post('cities/search/byColumn/archives', 'CityController@archivesSearchByColumn')->name('admin/cities/search/byColumn/archives');

        
          
        // category routes
        Route::get('categories/index/{offset?}/{limit?}', 'CategoryController@index')->name('admin/categories/index');
        Route::get('categories/create', 'CategoryController@create')->name('admin/categories/create');
        Route::post('categories/create', 'CategoryController@store')->name('admin/categories/store');
        Route::get('categories/edit/{id?}', 'CategoryController@edit')->name('admin/categories/edit');
        Route::post('categories/edit/{id}', 'CategoryController@update')->name('admin/categories/update');
        Route::get('categories/activate', 'CategoryController@activate')->name('admin/categories/activate');
        Route::get('categories/delete', 'CategoryController@delete')->name('admin/categories/delete');
        Route::post('categories/pagination/{offset?}/{limit?}', 'CategoryController@pagination')->name('admin/categories/pagination');
        Route::post('categories/search', 'CategoryController@search')->name('admin/categories/search');
        Route::post('categories/search/byColumn', 'CategoryController@searchByColumn')->name('admin/categories/search/byColumn');
        Route::get('categories/archives/{offset?}/{limit?}', 'CategoryController@archives')->name('admin/categories/archives');
        Route::get('categories/back', 'CategoryController@back')->name('admin/categories/back');
        Route::post('categories/pagination/archives/{offset?}/{limit?}', 'CategoryController@archivesPagination')->name('admin/categories/pagination/archives');
        Route::post('categories/search/archives', 'CategoryController@archivesSearch')->name('admin/categories/search/archives');
        Route::post('categories/search/byColumn/archives', 'CategoryController@archivesSearchByColumn')->name('admin/categories/search/byColumn/archives');

        
          
        // occasionsType routes
        Route::get('occasionsTypes/index/{offset?}/{limit?}', 'OccasionsTypeController@index')->name('admin/occasionsTypes/index');
        Route::get('occasionsTypes/create', 'OccasionsTypeController@create')->name('admin/occasionsTypes/create');
        Route::post('occasionsTypes/create', 'OccasionsTypeController@store')->name('admin/occasionsTypes/store');
        Route::get('occasionsTypes/edit/{id?}', 'OccasionsTypeController@edit')->name('admin/occasionsTypes/edit');
        Route::post('occasionsTypes/edit/{id}', 'OccasionsTypeController@update')->name('admin/occasionsTypes/update');
        Route::get('occasionsTypes/activate', 'OccasionsTypeController@activate')->name('admin/occasionsTypes/activate');
        Route::get('occasionsTypes/delete', 'OccasionsTypeController@delete')->name('admin/occasionsTypes/delete');
        Route::post('occasionsTypes/pagination/{offset?}/{limit?}', 'OccasionsTypeController@pagination')->name('admin/occasionsTypes/pagination');
        Route::post('occasionsTypes/search', 'OccasionsTypeController@search')->name('admin/occasionsTypes/search');
        Route::post('occasionsTypes/search/byColumn', 'OccasionsTypeController@searchByColumn')->name('admin/occasionsTypes/search/byColumn');
        Route::get('occasionsTypes/archives/{offset?}/{limit?}', 'OccasionsTypeController@archives')->name('admin/occasionsTypes/archives');
        Route::get('occasionsTypes/back', 'OccasionsTypeController@back')->name('admin/occasionsTypes/back');
        Route::post('occasionsTypes/pagination/archives/{offset?}/{limit?}', 'OccasionsTypeController@archivesPagination')->name('admin/occasionsTypes/pagination/archives');
        Route::post('occasionsTypes/search/archives', 'OccasionsTypeController@archivesSearch')->name('admin/occasionsTypes/search/archives');
        Route::post('occasionsTypes/search/byColumn/archives', 'OccasionsTypeController@archivesSearchByColumn')->name('admin/occasionsTypes/search/byColumn/archives');

        
          
        // occasion routes
        Route::get('occasions/index/{offset?}/{limit?}', 'OccasionController@index')->name('admin/occasions/index');
        Route::get('occasions/create', 'OccasionController@create')->name('admin/occasions/create');
        Route::post('occasions/create', 'OccasionController@store')->name('admin/occasions/store');
        Route::get('occasions/edit/{id?}', 'OccasionController@edit')->name('admin/occasions/edit');
        Route::post('occasions/edit/{id}', 'OccasionController@update')->name('admin/occasions/update');
        Route::get('occasions/activate', 'OccasionController@activate')->name('admin/occasions/activate');
        Route::get('occasions/delete', 'OccasionController@delete')->name('admin/occasions/delete');
        Route::post('occasions/pagination/{offset?}/{limit?}', 'OccasionController@pagination')->name('admin/occasions/pagination');
        Route::post('occasions/search', 'OccasionController@search')->name('admin/occasions/search');
        Route::post('occasions/search/byColumn', 'OccasionController@searchByColumn')->name('admin/occasions/search/byColumn');
        Route::get('occasions/archives/{offset?}/{limit?}', 'OccasionController@archives')->name('admin/occasions/archives');
        Route::get('occasions/back', 'OccasionController@back')->name('admin/occasions/back');
        Route::post('occasions/pagination/archives/{offset?}/{limit?}', 'OccasionController@archivesPagination')->name('admin/occasions/pagination/archives');
        Route::post('occasions/search/archives', 'OccasionController@archivesSearch')->name('admin/occasions/search/archives');
        Route::post('occasions/search/byColumn/archives', 'OccasionController@archivesSearchByColumn')->name('admin/occasions/search/byColumn/archives');

        
          
        // prizesType routes
        Route::get('prizesTypes/index/{offset?}/{limit?}', 'PrizesTypeController@index')->name('admin/prizesTypes/index');
        Route::get('prizesTypes/create', 'PrizesTypeController@create')->name('admin/prizesTypes/create');
        Route::post('prizesTypes/create', 'PrizesTypeController@store')->name('admin/prizesTypes/store');
        Route::get('prizesTypes/edit/{id?}', 'PrizesTypeController@edit')->name('admin/prizesTypes/edit');
        Route::post('prizesTypes/edit/{id}', 'PrizesTypeController@update')->name('admin/prizesTypes/update');
        Route::get('prizesTypes/activate', 'PrizesTypeController@activate')->name('admin/prizesTypes/activate');
        Route::get('prizesTypes/delete', 'PrizesTypeController@delete')->name('admin/prizesTypes/delete');
        Route::post('prizesTypes/pagination/{offset?}/{limit?}', 'PrizesTypeController@pagination')->name('admin/prizesTypes/pagination');
        Route::post('prizesTypes/search', 'PrizesTypeController@search')->name('admin/prizesTypes/search');
        Route::post('prizesTypes/search/byColumn', 'PrizesTypeController@searchByColumn')->name('admin/prizesTypes/search/byColumn');
        Route::get('prizesTypes/archives/{offset?}/{limit?}', 'PrizesTypeController@archives')->name('admin/prizesTypes/archives');
        Route::get('prizesTypes/back', 'PrizesTypeController@back')->name('admin/prizesTypes/back');
        Route::post('prizesTypes/pagination/archives/{offset?}/{limit?}', 'PrizesTypeController@archivesPagination')->name('admin/prizesTypes/pagination/archives');
        Route::post('prizesTypes/search/archives', 'PrizesTypeController@archivesSearch')->name('admin/prizesTypes/search/archives');
        Route::post('prizesTypes/search/byColumn/archives', 'PrizesTypeController@archivesSearchByColumn')->name('admin/prizesTypes/search/byColumn/archives');

        
          
        // slide routes
        Route::get('slides/index/{offset?}/{limit?}', 'SlideController@index')->name('admin/slides/index');
        Route::get('slides/create', 'SlideController@create')->name('admin/slides/create');
        Route::post('slides/create', 'SlideController@store')->name('admin/slides/store');
        Route::get('slides/edit/{id?}', 'SlideController@edit')->name('admin/slides/edit');
        Route::post('slides/edit/{id}', 'SlideController@update')->name('admin/slides/update');
        Route::get('slides/activate', 'SlideController@activate')->name('admin/slides/activate');
        Route::get('slides/delete', 'SlideController@delete')->name('admin/slides/delete');
        Route::post('slides/pagination/{offset?}/{limit?}', 'SlideController@pagination')->name('admin/slides/pagination');
        Route::post('slides/search', 'SlideController@search')->name('admin/slides/search');
        Route::post('slides/search/byColumn', 'SlideController@searchByColumn')->name('admin/slides/search/byColumn');
        Route::get('slides/archives/{offset?}/{limit?}', 'SlideController@archives')->name('admin/slides/archives');
        Route::get('slides/back', 'SlideController@back')->name('admin/slides/back');
        Route::post('slides/pagination/archives/{offset?}/{limit?}', 'SlideController@archivesPagination')->name('admin/slides/pagination/archives');
        Route::post('slides/search/archives', 'SlideController@archivesSearch')->name('admin/slides/search/archives');
        Route::post('slides/search/byColumn/archives', 'SlideController@archivesSearchByColumn')->name('admin/slides/search/byColumn/archives');

        
        
          
        // contestsType routes
        Route::get('contestsTypes/index/{offset?}/{limit?}', 'ContestsTypeController@index')->name('admin/contestsTypes/index');
        Route::get('contestsTypes/create', 'ContestsTypeController@create')->name('admin/contestsTypes/create');
        Route::post('contestsTypes/create', 'ContestsTypeController@store')->name('admin/contestsTypes/store');
        Route::get('contestsTypes/edit/{id?}', 'ContestsTypeController@edit')->name('admin/contestsTypes/edit');
        Route::post('contestsTypes/edit/{id}', 'ContestsTypeController@update')->name('admin/contestsTypes/update');
        Route::get('contestsTypes/activate', 'ContestsTypeController@activate')->name('admin/contestsTypes/activate');
        Route::get('contestsTypes/delete', 'ContestsTypeController@delete')->name('admin/contestsTypes/delete');
        Route::post('contestsTypes/pagination/{offset?}/{limit?}', 'ContestsTypeController@pagination')->name('admin/contestsTypes/pagination');
        Route::post('contestsTypes/search', 'ContestsTypeController@search')->name('admin/contestsTypes/search');
        Route::post('contestsTypes/search/byColumn', 'ContestsTypeController@searchByColumn')->name('admin/contestsTypes/search/byColumn');
        Route::get('contestsTypes/archives/{offset?}/{limit?}', 'ContestsTypeController@archives')->name('admin/contestsTypes/archives');
        Route::get('contestsTypes/back', 'ContestsTypeController@back')->name('admin/contestsTypes/back');
        Route::post('contestsTypes/pagination/archives/{offset?}/{limit?}', 'ContestsTypeController@archivesPagination')->name('admin/contestsTypes/pagination/archives');
        Route::post('contestsTypes/search/archives', 'ContestsTypeController@archivesSearch')->name('admin/contestsTypes/search/archives');
        Route::post('contestsTypes/search/byColumn/archives', 'ContestsTypeController@archivesSearchByColumn')->name('admin/contestsTypes/search/byColumn/archives');

        
          
        // contest routes
        Route::get('contests/index/{offset?}/{limit?}', 'ContestController@index')->name('admin/contests/index');
        Route::get('contests/create', 'ContestController@create')->name('admin/contests/create');
        Route::post('contests/create', 'ContestController@store')->name('admin/contests/store');
        Route::get('contests/edit/{id?}', 'ContestController@edit')->name('admin/contests/edit');
        Route::post('contests/edit/{id}', 'ContestController@update')->name('admin/contests/update');
        Route::get('contests/activate', 'ContestController@activate')->name('admin/contests/activate');
        Route::get('contests/delete', 'ContestController@delete')->name('admin/contests/delete');
        Route::post('contests/pagination/{offset?}/{limit?}', 'ContestController@pagination')->name('admin/contests/pagination');
        Route::post('contests/search', 'ContestController@search')->name('admin/contests/search');
        Route::post('contests/search/byColumn', 'ContestController@searchByColumn')->name('admin/contests/search/byColumn');
        Route::get('contests/archives/{offset?}/{limit?}', 'ContestController@archives')->name('admin/contests/archives');
        Route::get('contests/back', 'ContestController@back')->name('admin/contests/back');
        Route::post('contests/pagination/archives/{offset?}/{limit?}', 'ContestController@archivesPagination')->name('admin/contests/pagination/archives');
        Route::post('contests/search/archives', 'ContestController@archivesSearch')->name('admin/contests/search/archives');
        Route::post('contests/search/byColumn/archives', 'ContestController@archivesSearchByColumn')->name('admin/contests/search/byColumn/archives');

        
          
        // composition routes
        Route::get('compositions/index/{offset?}/{limit?}', 'CompositionController@index')->name('admin/compositions/index');
        Route::get('compositions/create', 'CompositionController@create')->name('admin/compositions/create');
        Route::post('compositions/create', 'CompositionController@store')->name('admin/compositions/store');
        Route::get('compositions/edit/{id?}', 'CompositionController@edit')->name('admin/compositions/edit');
        Route::post('compositions/edit/{id}', 'CompositionController@update')->name('admin/compositions/update');
        Route::get('compositions/activate', 'CompositionController@activate')->name('admin/compositions/activate');
        Route::get('compositions/delete', 'CompositionController@delete')->name('admin/compositions/delete');
        Route::post('compositions/pagination/{offset?}/{limit?}', 'CompositionController@pagination')->name('admin/compositions/pagination');
        Route::post('compositions/search', 'CompositionController@search')->name('admin/compositions/search');
        Route::post('compositions/search/byColumn', 'CompositionController@searchByColumn')->name('admin/compositions/search/byColumn');
        Route::get('compositions/archives/{offset?}/{limit?}', 'CompositionController@archives')->name('admin/compositions/archives');
        Route::get('compositions/back', 'CompositionController@back')->name('admin/compositions/back');
        Route::post('compositions/pagination/archives/{offset?}/{limit?}', 'CompositionController@archivesPagination')->name('admin/compositions/pagination/archives');
        Route::post('compositions/search/archives', 'CompositionController@archivesSearch')->name('admin/compositions/search/archives');
        Route::post('compositions/search/byColumn/archives', 'CompositionController@archivesSearchByColumn')->name('admin/compositions/search/byColumn/archives');

        
          
        // mediaLibrary routes
        Route::get('mediaLibrary/index/{offset?}/{limit?}', 'MediaLibraryController@index')->name('admin/mediaLibrary/index');
        Route::get('mediaLibrary/create', 'MediaLibraryController@create')->name('admin/mediaLibrary/create');
        Route::post('mediaLibrary/create', 'MediaLibraryController@store')->name('admin/mediaLibrary/store');
        Route::get('mediaLibrary/edit/{id?}', 'MediaLibraryController@edit')->name('admin/mediaLibrary/edit');
        Route::post('mediaLibrary/edit/{id}', 'MediaLibraryController@update')->name('admin/mediaLibrary/update');
        Route::get('mediaLibrary/activate', 'MediaLibraryController@activate')->name('admin/mediaLibrary/activate');
        Route::get('mediaLibrary/delete', 'MediaLibraryController@delete')->name('admin/mediaLibrary/delete');
        Route::post('mediaLibrary/pagination/{offset?}/{limit?}', 'MediaLibraryController@pagination')->name('admin/mediaLibrary/pagination');
        Route::post('mediaLibrary/search', 'MediaLibraryController@search')->name('admin/mediaLibrary/search');
        Route::post('mediaLibrary/search/byColumn', 'MediaLibraryController@searchByColumn')->name('admin/mediaLibrary/search/byColumn');
        Route::get('mediaLibrary/archives/{offset?}/{limit?}', 'MediaLibraryController@archives')->name('admin/mediaLibrary/archives');
        Route::get('mediaLibrary/back', 'MediaLibraryController@back')->name('admin/mediaLibrary/back');
        Route::post('mediaLibrary/pagination/archives/{offset?}/{limit?}', 'MediaLibraryController@archivesPagination')->name('admin/mediaLibrary/pagination/archives');
        Route::post('mediaLibrary/search/archives', 'MediaLibraryController@archivesSearch')->name('admin/mediaLibrary/search/archives');
        Route::post('mediaLibrary/search/byColumn/archives', 'MediaLibraryController@archivesSearchByColumn')->name('admin/mediaLibrary/search/byColumn/archives');

        
          
        // business routes
        Route::get('business/index/{offset?}/{limit?}', 'BusinessController@index')->name('admin/business/index');
        Route::get('business/create', 'BusinessController@create')->name('admin/business/create');
        Route::post('business/create', 'BusinessController@store')->name('admin/business/store');
        Route::get('business/edit/{id?}', 'BusinessController@edit')->name('admin/business/edit');
        Route::post('business/edit/{id}', 'BusinessController@update')->name('admin/business/update');
        Route::get('business/activate', 'BusinessController@activate')->name('admin/business/activate');
        Route::get('business/delete', 'BusinessController@delete')->name('admin/business/delete');
        Route::post('business/pagination/{offset?}/{limit?}', 'BusinessController@pagination')->name('admin/business/pagination');
        Route::post('business/search', 'BusinessController@search')->name('admin/business/search');
        Route::post('business/search/byColumn', 'BusinessController@searchByColumn')->name('admin/business/search/byColumn');
        Route::get('business/archives/{offset?}/{limit?}', 'BusinessController@archives')->name('admin/business/archives');
        Route::get('business/back', 'BusinessController@back')->name('admin/business/back');
        Route::post('business/pagination/archives/{offset?}/{limit?}', 'BusinessController@archivesPagination')->name('admin/business/pagination/archives');
        Route::post('business/search/archives', 'BusinessController@archivesSearch')->name('admin/business/search/archives');
        Route::post('business/search/byColumn/archives', 'BusinessController@archivesSearchByColumn')->name('admin/business/search/byColumn/archives');

        
          
        // cessation routes
        Route::get('cessation/index/{offset?}/{limit?}', 'CessationController@index')->name('admin/cessation/index');
        Route::get('cessation/create', 'CessationController@create')->name('admin/cessation/create');
        Route::post('cessation/create', 'CessationController@store')->name('admin/cessation/store');
        Route::get('cessation/edit/{id?}', 'CessationController@edit')->name('admin/cessation/edit');
        Route::post('cessation/edit/{id}', 'CessationController@update')->name('admin/cessation/update');
        Route::get('cessation/activate', 'CessationController@activate')->name('admin/cessation/activate');
        Route::get('cessation/delete', 'CessationController@delete')->name('admin/cessation/delete');
        Route::post('cessation/pagination/{offset?}/{limit?}', 'CessationController@pagination')->name('admin/cessation/pagination');
        Route::post('cessation/search', 'CessationController@search')->name('admin/cessation/search');
        Route::post('cessation/search/byColumn', 'CessationController@searchByColumn')->name('admin/cessation/search/byColumn');
        Route::get('cessation/archives/{offset?}/{limit?}', 'CessationController@archives')->name('admin/cessation/archives');
        Route::get('cessation/back', 'CessationController@back')->name('admin/cessation/back');
        Route::post('cessation/pagination/archives/{offset?}/{limit?}', 'CessationController@archivesPagination')->name('admin/cessation/pagination/archives');
        Route::post('cessation/search/archives', 'CessationController@archivesSearch')->name('admin/cessation/search/archives');
        Route::post('cessation/search/byColumn/archives', 'CessationController@archivesSearchByColumn')->name('admin/cessation/search/byColumn/archives');
        Route::post('financialStatements/search', 'CessationController@financialStatementsSearch')->name('admin/financialStatements/search');

        
          
        // transactionType routes
        Route::get('transactionTypes/index/{offset?}/{limit?}', 'TransactionTypeController@index')->name('admin/transactionTypes/index');
        Route::get('transactionTypes/create', 'TransactionTypeController@create')->name('admin/transactionTypes/create');
        Route::post('transactionTypes/create', 'TransactionTypeController@store')->name('admin/transactionTypes/store');
        Route::get('transactionTypes/edit/{id?}', 'TransactionTypeController@edit')->name('admin/transactionTypes/edit');
        Route::post('transactionTypes/edit/{id}', 'TransactionTypeController@update')->name('admin/transactionTypes/update');
        Route::get('transactionTypes/activate', 'TransactionTypeController@activate')->name('admin/transactionTypes/activate');
        Route::get('transactionTypes/delete', 'TransactionTypeController@delete')->name('admin/transactionTypes/delete');
        Route::post('transactionTypes/pagination/{offset?}/{limit?}', 'TransactionTypeController@pagination')->name('admin/transactionTypes/pagination');
        Route::post('transactionTypes/search', 'TransactionTypeController@search')->name('admin/transactionTypes/search');
        Route::post('transactionTypes/search/byColumn', 'TransactionTypeController@searchByColumn')->name('admin/transactionTypes/search/byColumn');
        Route::get('transactionTypes/archives/{offset?}/{limit?}', 'TransactionTypeController@archives')->name('admin/transactionTypes/archives');
        Route::get('transactionTypes/back', 'TransactionTypeController@back')->name('admin/transactionTypes/back');
        Route::post('transactionTypes/pagination/archives/{offset?}/{limit?}', 'TransactionTypeController@archivesPagination')->name('admin/transactionTypes/pagination/archives');
        Route::post('transactionTypes/search/archives', 'TransactionTypeController@archivesSearch')->name('admin/transactionTypes/search/archives');
        Route::post('transactionTypes/search/byColumn/archives', 'TransactionTypeController@archivesSearchByColumn')->name('admin/transactionTypes/search/byColumn/archives');

        
          
        // info routes
        Route::get('info/index/{offset?}/{limit?}', 'InfoController@index')->name('admin/info/index');
        Route::get('info/create', 'InfoController@create')->name('admin/info/create');
        Route::post('info/create', 'InfoController@store')->name('admin/info/store');
        Route::get('info/edit/{id?}', 'InfoController@edit')->name('admin/info/edit');
        Route::post('info/edit/{id}', 'InfoController@update')->name('admin/info/update');
        Route::get('info/activate', 'InfoController@activate')->name('admin/info/activate');
        Route::get('info/delete', 'InfoController@delete')->name('admin/info/delete');
        Route::post('info/pagination/{offset?}/{limit?}', 'InfoController@pagination')->name('admin/info/pagination');
        Route::post('info/search', 'InfoController@search')->name('admin/info/search');
        Route::post('info/search/byColumn', 'InfoController@searchByColumn')->name('admin/info/search/byColumn');
        Route::get('info/archives/{offset?}/{limit?}', 'InfoController@archives')->name('admin/info/archives');
        Route::get('info/back', 'InfoController@back')->name('admin/info/back');
        Route::post('info/pagination/archives/{offset?}/{limit?}', 'InfoController@archivesPagination')->name('admin/info/pagination/archives');
        Route::post('info/search/archives', 'InfoController@archivesSearch')->name('admin/info/search/archives');
        Route::post('info/search/byColumn/archives', 'InfoController@archivesSearchByColumn')->name('admin/info/search/byColumn/archives');

        
          
        // country routes
        Route::get('countries/index/{offset?}/{limit?}', 'CountryController@index')->name('admin/countries/index');
        Route::get('countries/create', 'CountryController@create')->name('admin/countries/create');
        Route::post('countries/create', 'CountryController@store')->name('admin/countries/store');
        Route::get('countries/edit/{id?}', 'CountryController@edit')->name('admin/countries/edit');
        Route::post('countries/edit/{id}', 'CountryController@update')->name('admin/countries/update');
        Route::get('countries/activate', 'CountryController@activate')->name('admin/countries/activate');
        Route::get('countries/delete', 'CountryController@delete')->name('admin/countries/delete');
        Route::post('countries/pagination/{offset?}/{limit?}', 'CountryController@pagination')->name('admin/countries/pagination');
        Route::post('countries/search', 'CountryController@search')->name('admin/countries/search');
        Route::post('countries/search/byColumn', 'CountryController@searchByColumn')->name('admin/countries/search/byColumn');
        Route::get('countries/archives/{offset?}/{limit?}', 'CountryController@archives')->name('admin/countries/archives');
        Route::get('countries/back', 'CountryController@back')->name('admin/countries/back');
        Route::post('countries/pagination/archives/{offset?}/{limit?}', 'CountryController@archivesPagination')->name('admin/countries/pagination/archives');
        Route::post('countries/search/archives', 'CountryController@archivesSearch')->name('admin/countries/search/archives');
        Route::post('countries/search/byColumn/archives', 'CountryController@archivesSearchByColumn')->name('admin/countries/search/byColumn/archives');

        
          
        // qualification routes
        Route::get('qualifications/index/{offset?}/{limit?}', 'QualificationController@index')->name('admin/qualifications/index');
        Route::get('qualifications/create', 'QualificationController@create')->name('admin/qualifications/create');
        Route::post('qualifications/create', 'QualificationController@store')->name('admin/qualifications/store');
        Route::get('qualifications/edit/{id?}', 'QualificationController@edit')->name('admin/qualifications/edit');
        Route::post('qualifications/edit/{id}', 'QualificationController@update')->name('admin/qualifications/update');
        Route::get('qualifications/activate', 'QualificationController@activate')->name('admin/qualifications/activate');
        Route::get('qualifications/delete', 'QualificationController@delete')->name('admin/qualifications/delete');
        Route::post('qualifications/pagination/{offset?}/{limit?}', 'QualificationController@pagination')->name('admin/qualifications/pagination');
        Route::post('qualifications/search', 'QualificationController@search')->name('admin/qualifications/search');
        Route::post('qualifications/search/byColumn', 'QualificationController@searchByColumn')->name('admin/qualifications/search/byColumn');
        Route::get('qualifications/archives/{offset?}/{limit?}', 'QualificationController@archives')->name('admin/qualifications/archives');
        Route::get('qualifications/back', 'QualificationController@back')->name('admin/qualifications/back');
        Route::post('qualifications/pagination/archives/{offset?}/{limit?}', 'QualificationController@archivesPagination')->name('admin/qualifications/pagination/archives');
        Route::post('qualifications/search/archives', 'QualificationController@archivesSearch')->name('admin/qualifications/search/archives');
        Route::post('qualifications/search/byColumn/archives', 'QualificationController@archivesSearchByColumn')->name('admin/qualifications/search/byColumn/archives');

        
      //ROUTEFROMCOMMANDLINE

    });
});
