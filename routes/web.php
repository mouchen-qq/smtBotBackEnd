<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $data = "{\"data\":[{\"id\":\"608780808977288_122112441950786321\",\"message\":\"new post to tets\",\"created_time\":\"2025-03-23T22:46:24+0000\",\"status_type\":\"mobile_status_update\"},{\"id\":\"608780808977288_122106455786786321\",\"full_picture\":\"https:\\\/\\\/scontent.fcmn3-2.fna.fbcdn.net\\\/v\\\/t39.30808-6\\\/481768495_122106455792786321_5559718373646619800_n.png?stp=dst-png_s720x720&_nc_cat=108&ccb=1-7&_nc_sid=6ee11a&_nc_ohc=XSsI_WncJgsQ7kNvgHmhOny&_nc_oc=AdnQkB2qJu4DZXrwO2Wkfe_XTLmNe4VMOn68MSvpgGChowiqpSnm9o7lN6urrALRFxQ&_nc_zt=23&_nc_ht=scontent.fcmn3-2.fna&edm=AKIiGfEEAAAA&_nc_gid=IkYoN_LPgEf3bunHOLgaMg&oh=00_AYF-yMK2gZVINXZzrp-yJdR06pbAiJwHv-tHt-zhV6c7Vw&oe=67E65733\",\"created_time\":\"2025-03-14T12:17:27+0000\",\"status_type\":\"added_photos\"},{\"id\":\"608780808977288_122106456626786321\",\"full_picture\":\"https:\\\/\\\/scontent.fcmn2-2.fna.fbcdn.net\\\/v\\\/t39.30808-6\\\/482075085_122121017960648630_3019014001792016819_n.jpg?_nc_cat=111&ccb=1-7&_nc_sid=a5f93a&_nc_ohc=liwadS0PS0IQ7kNvgGaWLS6&_nc_oc=AdkJ-uVFEEttgZBkE58a6MjEZgwqNW8D4We5fnyPo3Ie5ZLrT5nFRCrBfat4c0AgRoE&_nc_zt=23&_nc_ht=scontent.fcmn2-2.fna&edm=AKIiGfEEAAAA&_nc_gid=IkYoN_LPgEf3bunHOLgaMg&oh=00_AYGJC3NqOe3SLcAC99iyWoB3Pv9wyiMPDXUPXovAHdw65g&oe=67E65A6F\",\"created_time\":\"2025-03-14T12:16:20+0000\",\"status_type\":\"added_photos\"},{\"id\":\"608780808977288_122108438204786321\",\"full_picture\":\"https:\\\/\\\/scontent.fcmn2-2.fna.fbcdn.net\\\/v\\\/t15.5256-10\\\/483898248_9204853889635803_8203007519122345570_n.jpg?_nc_cat=111&ccb=1-7&_nc_sid=282d23&_nc_ohc=y4XBrBDIIAwQ7kNvgHlshgc&_nc_oc=AdmRmVVAe6kgguaUIexgrx7AJCSVzlz1g9ResisTjw7N74cI15qYWHLcENOP7fKE6QE&_nc_zt=23&_nc_ht=scontent.fcmn2-2.fna&edm=AKIiGfEEAAAA&_nc_gid=IkYoN_LPgEf3bunHOLgaMg&oh=00_AYFYJYRgRw98dTJfpjuT6GYyRQzJGKiIhUfHAt6xfZ0X5A&oe=67E679F1\",\"message\":\"this is a video with text\",\"created_time\":\"2025-03-11T13:54:49+0000\",\"status_type\":\"added_video\"},{\"id\":\"608780808977288_122108401004786321\",\"message\":\"fist post here I \\ud83d\\ude01 made Lemon Garlic Butter Chicken Bites with Savory Parmesan Linguine, \\u2764\\ufe0f and it was delicious! The chicken is so tender and the creamy parmesan pasta is the perfect pairing. Simple, flavorful and a meal everyone will enjoy!\\nFor more delicious Recipes Join us : Air Fryer Recipes for Beginners \\u2764\\ufe0f\\nIngredients:\\n1 lb boneless, skinless chicken breast, cut into bite-sized pieces\\nZest and juice of 1 lemon\\n1\\\/2 tsp Italian seasoning\\n8 oz linguine\\n2 tbsp butter\\n3\\\/4 cup grated Parmesan cheese...\",\"created_time\":\"2025-03-11T11:15:55+0000\",\"status_type\":\"mobile_status_update\"}],\"paging\":{\"cursors\":{\"before\":\"QVFIUkdtOGUzZAUhpb0JfUVNZATHNJQ2pJY0o2TG1TMlZAVWDE5bEg5N2kyRTNWN1Nwb1VsNnFwMVFoZAm9TekhCQTZA4dUcxNDZAZAUk5mWUhyenl3enVPeTlUUmJIbW04RzgtODMzU3h6Nk5KUHh5ZAzV3WG9NSFZAxeFpFaVFGaEh0Y3plRXZA6RmFROFlhRnFwRXJPbDhGemhTU1F0M0VyLWV0bWxnQ1FSXzJ1OE1DSy1ObDBWal9zRXJqdDR4bm80b19VUk82RG9oM20wYWtCUm1NS2RJcEI3S3gwTWx6VE9paEFFSDZA3eWJ2MF85ek4tekptMzk3SHNrZAWpKZAEZASREx6clJkTEpiTU5mZAjAtVXVvQTh3UFRTZAmtvOFlWQVM2VVVuVWt2bjlCek0wczVZAanF1aU9jTlVKcl82eTRiRl9LMVRPd3NvR19NQi0zLWhnalhwQjVaQzhaUFBHRGs5YXhNT2ZAXc2pHQl9HRWtZASzRPTjI5bTVXN0dmTFhWOUEtYzdER2FpTDkxcDBfajctUlUtM2k5d1RWQ0ZAScDBPVnRhV3lQZAkYzZAUgwRE5HeFQzQy0tc2RkekV6WXdXdTdmalJoTURjb1JkODBtYVRva0I2SWlLZAjc0QndtTWxabzhkSWNDQlZAEdDYxZA1VqNUhkd01jQjk2elFoQUduVV8xWUZAlam9JV3Q5YjdRdk1FaGs3bkRBMVZAZAZAENkcXRoRGlkMTZASZAEtLZAE1ZALVB3TTJnZAFdjc3MwS3pVaTRvODM5a25RY0xRUWtxb2dDbVdKeFRWdEh0NkEyTGdWTkxaT3BUQk9hZA2JRZAktGUFJlNEpVZAnpEc01qU2NHNUNkWWFNQWFta1hRNUF4eFMyQ1FZAOUV4WVNRUTZAsR3BuMHFTMnNsUG1ZATXJUbkJYMUw1dElld3dVS21lYU16TDh0QXpCQmlqUFBRbnpSZAElOQWR1NTQwUHJNY1hDZAXRMOHg2Y0VZANGhyeG5EVTNpWm82VzFvY0VKUDVuVnZAHampDMGJ6THVGYWhwb0RWQ0phb2pTOEJWS2ExSFZAKZAk55ODhUSXpPdVEZD\",\"after\":\"QVFIUmhkc04wcU5FdWd3RlZA2SVkxR2NuTU5Fa01RTmpxZAHlrazBaX2s2RDEzbDJMeGwzLVo5OWNkRWExR2tJellEVVBnNDRncTVobjh2aEl0MGFyYngtNlZA5cGhmWGVpTkVBY2F6a21WMmlXWXFPVngwMk12dm0weV83akpGTHpKLW9jbXR3M3BQM3BqekVYeUNkZAmRxWnNsWEcwTGY5V296eC1nUG40ZAnNzNjlBNWtzUHk5ZAi1IVlBoeWhPN1dBYVk1RXVpME1VaDR2d1pSODRFUHNqOVNfaHRadV9LRUxDMUxNd3ZALdEloTUxaUGJUcGF1dEFvWGFXeGh4SV9xRWg5X202MGQyY0FBX3VJS01Bd3FyTy1pTVhCWDR3MzFVTXlrbHZAhck9yWXh4eUw4WF9JNElzLXFRU2ozeGRvS3hodWJ4M0ZAONWhQTkpOaDE3ZAEF2TXlweGpBQ3U0bWVDaTlhU05BVm0yTV9tX052UDBlMm14ZAUZARV1NsVjlZAbTBhanNXdUJ2ZAGF1d0c3LWJWSlRKZAUM1ZAXY0Qi1mZAXhXdnVudlJXTTJPb2dEOU1rNG93LTlyQWNzUVlobHVQUEtzYkdQTXpkaUlxOTJfNVg0MUl6bXJySXZA1MDFnM1NCcU9HQ1Q5cnZAlU0FXSmRSTjd0U1BfRG1mN2lwZAG9BMWhlNHFyTGpHemlBdEtTUDNCdzRNQWtjZAm5iYmp1c1dIMkZAZANzVubEhzenlxSi1reTBadmVDZAG91clJXMUwzN1QyajJFTGxyRmRSQnFFZAWVYSHhWempGMjFlYnJrYkJtSnRfckpXZAmdQNGpxaTUzMXBZAeDB4QVJ3ODl4dWgyR1Vsek14VjM1bHFUUnVpWkJjNVM1UU9LOVZApN3hLbkhKQjJTbnZAOZAEZAFT1k3X3JDVWRyUEo2aVBEdG9qS0pqX3E5VnhLSkR0MUlWeTg4azdKazNIZAmF0UlNmZADAyWGFPZAwZDZD\"}}}";
    dd(json_decode($data));
    return redirect()->route('login');
});


Route::prefix('admin')->name('admin.')->middleware('auth','isAdmin')->group(function () {
    //Dashboard
    Route::get('/', 'admin\DashboardController@index')->name('home');

    Route::resource('admins','admin\admins\AdminController');
    Route::resource('users','admin\users\UserController');

});

require __DIR__.'/auth.php';
