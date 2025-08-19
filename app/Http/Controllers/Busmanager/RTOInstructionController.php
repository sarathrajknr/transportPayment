<?php

namespace App\Http\Controllers\Busmanager;

use App\Http\Controllers\Controller;
use App\Models\RTOInstruction;
use Illuminate\Http\Request;

class RTOInstructionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $instructions = RTOInstruction::latest()->get();
    //     return view('busmanager.rto_instructions.index', compact('instructions'));
    // }

    /**
     * Show the form for creating a new resource or editing if one exists.
     */
    public function create()
    {
        // Check if instruction exists
        $existingInstruction = RTOInstruction::first(); // Adjust condition as needed

        return view('busmanager.rto_instructions.create', compact('existingInstruction'));
    }

    /**
     * Store or update the instruction depending on existence.
     */
    public function store(Request $request)
    {
        $request->validate([
            'instruction' => 'required|string',
        ]);

        // Check if instruction already exists
        $existingInstruction = RTOInstruction::first(); // Adjust condition as needed

        if ($existingInstruction) {
            // Update existing instruction
            $existingInstruction->update([
                'instruction' => $request->instruction,
            ]);

            return redirect()->route('busmanager.rto_instructions.create')
                             ->with('success', 'Instruction updated successfully.');
        } else {
            // Create new instruction
            RTOInstruction::create([
                'instruction' => $request->instruction,
            ]);

            return redirect()->route('busmanager.rto_instructions.create')
                             ->with('success', 'Instruction added successfully.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RTOInstruction $rto_instruction)
    {
        return view('busmanager.rto_instructions.edit', compact('rto_instruction'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RTOInstruction $rto_instruction)
    {
        $request->validate([
            'instruction' => 'required|string',
        ]);

        $rto_instruction->update([
            'instruction' => $request->instruction,
        ]);

        return redirect()->route('busmanager.rto_instructions.create')
                         ->with('success', 'Instruction updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(RTOInstruction $rto_instruction)
    // {
    //     $rto_instruction->delete();

    //     return redirect()->route('busmanager.rto_instructions.index')
    //                      ->with('success', 'Instruction deleted successfully.');
    // }


}
