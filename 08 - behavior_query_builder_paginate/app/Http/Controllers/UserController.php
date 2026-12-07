<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        // $users = DB::table('users')
        //     ->select('users.id', 'users.name', 'users.status')
        //     ->where('users.status', '=', '1')
        //     ->orderBy('name', 'asc')
        //     // ->oldest('name') // order by no formato asc
        //     // ->latest('name') // order by no formato desc
        //     // ->inRandomOrder() // ordernação randomica
        //     ->limit(10) // Limita a quantidade de registro
        //     ->offset(10) // inicia a listagem a partir de value
        //     ->get();

        // foreach ($users as $user) {
        //     echo "#{$user->id} Nome: {$user->name} {$user->status}<br>";
        // }

        // $users = DB::table('users')
        //     ->selectRaw('users.id, users.name, CASE WHEN users.status = 1 THEN "ATIVO" ELSE "INATIVO" END status_description')
        //     ->whereRaw('(SELECT COUNT(1) FROM addresses a WHERE a.user = users.id) > 2')
        //     ->whereRaw('users.status = 1')
        //     ->ordrByRaw('updated_at - created_at', 'asc')
        //     ->get();

        // $users = DB::select(
        //     DB::raw('SELECT 
        //                     users.id, 
        //                     users.name,
        //                     CASE 
        //                         WHEN users.status = 1 THEN "ATIVO" 
        //                         ELSE "INATIVO"
        //                     END status_description

        //                     FROM users
        //                     WHERE (SELECT COUNT(1) FROM addresses a WHERE a.user = users.id) > 2
        //                         AND users.status = :userStatus
        //                     ORDER BY updated_at - created_at asc;'), ['userStatus' => '1']);

        // foreach ($users as $user) {
        //     echo "#{$user->id} Nome: {$user->name} {$user->status_description}<br>";
        // }

        // DB::table('users')->where('id', '<', '500')->chunkById(50, function($users){
            // foreach ($users as $user) {
            //     echo "#{$user->id} Nome: {$user->name} {$user->status}<br>";
            // }

        //     echo "Encerrou um ciclo!<br>";
        //     sleep(1);
        // });

        // $users = DB::table('users')
        //     // ->whereIn('users.status', [0,1])
        //     ->whereNotIn('users.status', [0,1])
        //     // ->whereNull('')
        //     ->whereNotNull('users.name')
        //     // ->whereColumn('created_at', '=', 'updated_at')
        //     ->whereDate('updated_at', '>', '2018-11-30 17:30:00')
        //     ->whereDay('updated_at', '=', '01')
        //     ->whereMonth('updated_at', '=', '01')
        //     ->whereYear('updated_at', '=', '2019')
        //     ->whereTime('updated_at', '>', '17:30:00')
        //     ->get();

        // foreach ($users as $user) {
        //     echo "#{$user->id} Nome: {$user->name} {$user->status}<br>";
        // }

        // $users = DB::table('users')
        //     ->select('users.id', 'users.name', 'users.status', 'addresses.address')
        //     // ->leftJoin('addresses', 'users.id', '=', 'addresses.user')
        //     ->join('addresses', function($join){
        //         $join->on('users.id', '=', 'addresses.user')
        //             ->where('addresses.status', '=', 1);
        //     })
        //     ->orderBy('users.id', 'asc')
        //     ->get();

        // echo "Total de registros: {$users->count()}<br>";
        
        // foreach ($users as $user) {
        //     echo "#{$user->id} Nome: {$user->name} {$user->status} - {$user->address}<br>";
        // }

        // DB::table('users')->insert([
        //     'name' => 'Gustavo web',
        //     'email' => 'cursos@upinside.com.br',
        //     'password' => bcrypt('123456'),
        //     'status' => 1,
        // ]);

        // DB::table('users')
        //     ->where('id', '=', '1002')
        //     ->update(['email' => 'gustavo@upinside.com.br']);

        // DB::table('users')->where('id', '=', '1002')->delete();

        // $users = DB::table('users')->simplePaginate(50);
        $users = DB::table('users')->paginate(50);

        foreach ($users as $user) {
            echo "#{$user->id} Nome: {$user->name} {$user->status}<br>";
        }

        echo $users->links();
    }
}
