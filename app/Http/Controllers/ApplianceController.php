<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApplianceController extends Controller
{
    // Use the .local hostname instead of an IP address
    private $espUrl = 'http://smartappliance.local'; 

    // --- DEVICE 1 ---
    public function turnOn1()
    {
        try {
            Http::timeout(5)->get($this->espUrl . '/on1');
            $status = 'Main Light turned ON';
            session(['device1_state' => 'ON']); // <--- SAVES STATE
        } catch (\Exception $e) { 
            $status = 'Error connecting.'; 
        }
        return redirect('/')->with('status', $status);
    }

    public function turnOff1()
    {
        try {
            Http::timeout(5)->get($this->espUrl . '/off1');
            $status = 'Main Light turned OFF';
            session(['device1_state' => 'OFF']); // <--- SAVES STATE
        } catch (\Exception $e) { 
            $status = 'Error connecting.'; 
        }
        return redirect('/')->with('status', $status);
    }

    // --- DEVICE 2 ---
    public function turnOn2()
    {
        try {
            Http::timeout(5)->get($this->espUrl . '/on2');
            $status = 'Fan turned ON';
            session(['device2_state' => 'ON']); 
        } catch (\Exception $e) { $status = 'Error connecting.'; }
        return redirect('/')->with('status', $status);
    }

    public function turnOff2()
    {
        try {
            Http::timeout(5)->get($this->espUrl . '/off2');
            $status = 'Fan turned OFF';
            session(['device2_state' => 'OFF']); 
        } catch (\Exception $e) { $status = 'Error connecting.'; }
        return redirect('/')->with('status', $status);
    }
}