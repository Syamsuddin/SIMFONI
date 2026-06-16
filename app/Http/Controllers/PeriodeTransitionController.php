<?php

namespace App\Http\Controllers;

use App\Models\PeriodeEvaluasi;
use App\StateMachines\PeriodeStateMachine;
use InvalidArgumentException;

class PeriodeTransitionController extends Controller
{
    public function advance(PeriodeEvaluasi $periode, PeriodeStateMachine $stateMachine)
    {
        try {
            $stateMachine->advance($periode);
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        $statusLabel = str_replace('_', ' ', $periode->status);

        return redirect()->route('periode.show', $periode)
            ->with('success', "Periode berhasil dimajukan ke {$statusLabel}.");
    }
}
