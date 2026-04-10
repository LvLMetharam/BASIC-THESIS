<?php

namespace App\Http\Controllers;

use App\Models\DonationSchedule;
use App\Models\Donor;
use App\Models\HospitalBloodInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class DonationScheduleController extends Controller
{
    public function create()
    {
        $user = Auth::user();

        if ($user->role !== 'donor') {
            return redirect()->route('healthcare.dashboard');
        }

        $donor = Donor::where('user_id', $user->id)->first()
            ?? Donor::where('email', $user->email)->first();

        $hospitals = HospitalBloodInventory::select('hospital_name')
            ->whereNotNull('hospital_name')
            ->distinct()
            ->orderBy('hospital_name')
            ->pluck('hospital_name');

        return view('donor.schedule', compact('user', 'donor', 'hospitals'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'donor') {
            return redirect()->route('healthcare.dashboard');
        }

        $donor = Donor::where('user_id', $user->id)->first()
            ?? Donor::where('email', $user->email)->first();

        if (!$donor) {
            return back()->withErrors([
                'schedule' => 'Donor profile not found.'
            ])->withInput();
        }

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'age' => 'required|integer|min:18|max:65',
            'sex' => 'required|in:Male,Female',

            // Kung gusto mong payagan ang Unknown sa scheduling, ibalik mo lang ang Unknown dito
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',

            'contact_number' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'home_address' => 'required|string',

            'donation_type' => 'required|in:walk_in,home_service',
            'hospital_name' => 'nullable|string|max:255',

            // Bawal ang same-day, tomorrow onward only
            'preferred_date' => 'required|date|after:today',
            'preferred_time' => 'required|date_format:H:i',

            'collection_address' => 'nullable|string',

            // Keep muna natin ito para hindi masira current form mo
            'donated_last_3_months' => 'required|in:yes,no',
            'has_medical_conditions' => 'required|in:yes,no',
            'medical_condition_details' => 'nullable|string|max:255',
            'taking_medications' => 'required|in:yes,no',
            'medication_details' => 'nullable|string|max:255',
            'additional_notes' => 'nullable|string',
        ], [
            'preferred_date.after' => 'Same-day scheduling is not allowed. Please choose a future date.',
            'blood_type.in' => 'If you do not know your blood type, please get a blood test first before scheduling.',
        ]);

        if ($validated['donation_type'] === 'walk_in' && empty($validated['hospital_name'])) {
            return back()->withErrors([
                'hospital_name' => 'Hospital is required for walk-in donation.'
            ])->withInput();
        }

        if ($validated['donation_type'] === 'home_service' && empty($validated['collection_address'])) {
            return back()->withErrors([
                'collection_address' => 'Collection address is required for home service.'
            ])->withInput();
        }

        if ($validated['has_medical_conditions'] === 'yes' && empty($validated['medical_condition_details'])) {
            return back()->withErrors([
                'medical_condition_details' => 'Please specify the medical condition.'
            ])->withInput();
        }

        if ($validated['taking_medications'] === 'yes' && empty($validated['medication_details'])) {
            return back()->withErrors([
                'medication_details' => 'Please specify the medication.'
            ])->withInput();
        }

        // REAL 3-MONTH RESTRICTION BASED ON DONOR RECORD
        if ($donor->last_donated) {
            $lastDonated = Carbon::parse($donor->last_donated);

            if ($lastDonated->copy()->addMonths(3)->isFuture()) {
                return back()->withErrors([
                    'preferred_date' => 'You cannot schedule yet. Donors must wait at least 3 months after their last donation.'
                ])->withInput();
            }
        }

        // OPERATING HOURS: 8:00 AM to 5:00 PM only
        $preferredTime = Carbon::createFromFormat('H:i', $validated['preferred_time']);
        $startTime = Carbon::createFromFormat('H:i', '08:00');
        $endTime = Carbon::createFromFormat('H:i', '17:00');

        if ($preferredTime->lt($startTime) || $preferredTime->gt($endTime)) {
            return back()->withErrors([
                'preferred_time' => 'Scheduling is only allowed between 8:00 AM and 5:00 PM.'
            ])->withInput();
        }

        $slotLimit = $this->getSlotLimit($validated['donation_type']);

        $existingCount = DonationSchedule::where('donation_type', $validated['donation_type'])
            ->whereDate('preferred_date', $validated['preferred_date'])
            ->where('preferred_time', $validated['preferred_time'])
            ->whereIn('status', ['pending', 'approved'])
            ->count();

        if ($existingCount >= $slotLimit) {
            return back()->withErrors([
                'preferred_time' => 'This schedule is already fully booked. Please choose another time.'
            ])->withInput();
        }

        DonationSchedule::create([
            'user_id' => $user->id,
            'full_name' => $validated['full_name'],
            'age' => $validated['age'],
            'sex' => $validated['sex'],
            'blood_type' => $validated['blood_type'],
            'contact_number' => $validated['contact_number'],
            'email' => $validated['email'],
            'home_address' => $validated['home_address'],

            'donation_type' => $validated['donation_type'],
            'hospital_name' => $validated['hospital_name'] ?? null,
            'preferred_date' => $validated['preferred_date'],
            'preferred_time' => $validated['preferred_time'],
            'collection_address' => $validated['collection_address'] ?? null,

            
            'donated_last_3_months' => $validated['donated_last_3_months'] === 'yes',
            'has_medical_conditions' => $validated['has_medical_conditions'] === 'yes',
            'medical_condition_details' => $validated['medical_condition_details'] ?? null,
            'taking_medications' => $validated['taking_medications'] === 'yes',
            'medication_details' => $validated['medication_details'] ?? null,

            'additional_notes' => $validated['additional_notes'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Your blood donation request has been successfully submitted. Our healthcare staff will review and contact you shortly.');
    }

    public function healthcareIndex()
    {
        $user = Auth::user();

        if ($user->role !== 'healthcare') {
            return redirect()->route('donor.dashboard');
        }

        $schedules = DonationSchedule::orderBy('preferred_date')
            ->orderBy('preferred_time')
            ->get();

        $events = $schedules->map(function ($schedule) {
            return [
                'id' => $schedule->id,
                'title' => $schedule->full_name . ' - ' . strtoupper(str_replace('_', ' ', $schedule->donation_type)),
                'date' => $schedule->preferred_date->format('Y-m-d'),
                'time' => date('h:i A', strtotime($schedule->preferred_time)),
                'status' => $schedule->status,
                'hospital' => $schedule->hospital_name,
                'address' => $schedule->collection_address,
            ];
        });

        return view('healthcare.schedules', compact('schedules', 'events'));
    }

    public function availability(Request $request)
    {
        $request->validate([
            'donation_type' => 'required|in:walk_in,home_service',
            'preferred_date' => 'required|date|after:today',
        ], [
            'preferred_date.after' => 'Same-day scheduling is not allowed. Please choose a future date.',
        ]);

        $slotLimit = $this->getSlotLimit($request->donation_type);

        $timeSlots = [
            '08:00', '09:00', '10:00', '11:00',
            '13:00', '14:00', '15:00', '16:00',
        ];

        $result = [];

        foreach ($timeSlots as $time) {
            $count = DonationSchedule::where('donation_type', $request->donation_type)
                ->whereDate('preferred_date', $request->preferred_date)
                ->where('preferred_time', $time)
                ->whereIn('status', ['pending', 'approved'])
                ->count();

            $result[] = [
                'time' => $time,
                'booked' => $count,
                'limit' => $slotLimit,
                'available' => $count < $slotLimit,
            ];
        }

        return response()->json($result);
    }

   public function updateStatus(Request $request, $id)
{
    $user = Auth::user();

    if ($user->role !== 'healthcare') {
        return redirect()->route('donor.dashboard');
    }

    $request->validate([
        'status' => 'required|in:pending,approved,completed,cancelled'
    ]);

    $schedule = DonationSchedule::findOrFail($id);

    $oldStatus = $schedule->status;
    $schedule->status = $request->status;
    $schedule->save();

    // If completed, create donation history automatically
    if ($request->status === 'completed' && $oldStatus !== 'completed') {
        $donor = Donor::where('user_id', $schedule->user_id)->first()
            ?? Donor::where('email', $schedule->email)->first();

        if ($donor) {
            $existingDonation = \App\Models\Donation::where('donor_id', $donor->id)
                ->whereDate('donated_at', $schedule->preferred_date)
                ->where('blood_type', $schedule->blood_type)
                ->first();

            if (!$existingDonation) {
                $donationDateTime = Carbon::parse($schedule->preferred_date)->format('Y-m-d') . ' ' . $schedule->preferred_time;
                $donationAt = Carbon::createFromFormat('Y-m-d H:i', $donationDateTime);

                \App\Models\Donation::create([
                    'donor_id'      => $donor->id,
                    'blood_type'    => $schedule->blood_type,
                    'quantity'      => 1,
                    'donated_at'    => $donationAt,
                    'expiry_date'   => $donationAt->copy()->addDays(42),
                    'hospital_id'   => null,
                    'hospital_name' => $schedule->hospital_name,
                ]);
            }

            $donor->last_donated = Carbon::parse($schedule->preferred_date)->format('Y-m-d');
            $donor->save();
        }
    }

    return back()->with('success', 'Schedule status updated successfully.');
}

    private function getSlotLimit(string $donationType): int
    {
        return $donationType === 'walk_in' ? 5 : 3;
    }

    // API ENDPOINTS

    public function apiHospitals(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'donor') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.'
            ], 403);
        }

        $hospitals = HospitalBloodInventory::select('hospital_name')
            ->whereNotNull('hospital_name')
            ->distinct()
            ->orderBy('hospital_name')
            ->pluck('hospital_name')
            ->values();

        return response()->json([
            'success' => true,
            'data' => $hospitals,
        ]);
    }

    public function apiAvailability(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'donation_type' => 'required|in:walk_in,home_service',
            'preferred_date' => 'required|date|after:today',
        ], [
            'preferred_date.after' => 'Same-day scheduling is not allowed. Please choose a future date.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $slotLimit = $this->getSlotLimit($request->donation_type);

        $timeSlots = [
            '08:00', '09:00', '10:00', '11:00',
            '13:00', '14:00', '15:00', '16:00',
        ];

        $result = [];

        foreach ($timeSlots as $time) {
            $count = DonationSchedule::where('donation_type', $request->donation_type)
                ->whereDate('preferred_date', $request->preferred_date)
                ->where('preferred_time', $time)
                ->whereIn('status', ['pending', 'approved'])
                ->count();

            $result[] = [
                'time' => $time,
                'booked' => $count,
                'limit' => $slotLimit,
                'available' => $count < $slotLimit,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }

    public function apiStore(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'donor') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'age' => 'required|integer|min:18|max:65',
            'sex' => 'required|in:Male,Female',

            // Kung gusto mong payagan ang Unknown sa scheduling API, ibalik mo lang ang Unknown dito
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',

            'contact_number' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'home_address' => 'required|string',

            'donation_type' => 'required|in:walk_in,home_service',
            'hospital_name' => 'nullable|string|max:255',
            'preferred_date' => 'required|date|after:today',
            'preferred_time' => 'required|date_format:H:i',
            'collection_address' => 'nullable|string',

            'donated_last_3_months' => 'required|in:yes,no',
            'has_medical_conditions' => 'required|in:yes,no',
            'medical_condition_details' => 'nullable|string|max:255',
            'taking_medications' => 'required|in:yes,no',
            'medication_details' => 'nullable|string|max:255',
            'additional_notes' => 'nullable|string',
        ], [
            'preferred_date.after' => 'Same-day scheduling is not allowed. Please choose a future date.',
            'blood_type.in' => 'If you do not know your blood type, please get a blood test first before scheduling.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        $donor = Donor::where('user_id', $user->id)->first()
            ?? Donor::where('email', $user->email)->first();

        if (!$donor) {
            return response()->json([
                'success' => false,
                'message' => 'Donor profile not found.'
            ], 404);
        }

        if ($validated['donation_type'] === 'walk_in' && empty($validated['hospital_name'])) {
            return response()->json([
                'success' => false,
                'message' => 'Hospital is required for walk-in donation.'
            ], 422);
        }

        if ($validated['donation_type'] === 'home_service' && empty($validated['collection_address'])) {
            return response()->json([
                'success' => false,
                'message' => 'Collection address is required for home service.'
            ], 422);
        }

        if ($validated['has_medical_conditions'] === 'yes' && empty($validated['medical_condition_details'])) {
            return response()->json([
                'success' => false,
                'message' => 'Please specify the medical condition.'
            ], 422);
        }

        if ($validated['taking_medications'] === 'yes' && empty($validated['medication_details'])) {
            return response()->json([
                'success' => false,
                'message' => 'Please specify the medication.'
            ], 422);
        }

        // REAL 3-MONTH RESTRICTION BASED ON DONOR RECORD
        if ($donor->last_donated) {
            $lastDonated = Carbon::parse($donor->last_donated);

            if ($lastDonated->copy()->addMonths(3)->isFuture()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot schedule yet. Donors must wait at least 3 months after their last donation.'
                ], 422);
            }
        }

        // OPERATING HOURS: 8:00 AM to 5:00 PM only
        $preferredTime = Carbon::createFromFormat('H:i', $validated['preferred_time']);
        $startTime = Carbon::createFromFormat('H:i', '08:00');
        $endTime = Carbon::createFromFormat('H:i', '17:00');

        if ($preferredTime->lt($startTime) || $preferredTime->gt($endTime)) {
            return response()->json([
                'success' => false,
                'message' => 'Scheduling is only allowed between 8:00 AM and 5:00 PM.'
            ], 422);
        }

        $slotLimit = $this->getSlotLimit($validated['donation_type']);

        $existingCount = DonationSchedule::where('donation_type', $validated['donation_type'])
            ->whereDate('preferred_date', $validated['preferred_date'])
            ->where('preferred_time', $validated['preferred_time'])
            ->whereIn('status', ['pending', 'approved'])
            ->count();

        if ($existingCount >= $slotLimit) {
            return response()->json([
                'success' => false,
                'message' => 'This schedule is already fully booked. Please choose another time.'
            ], 422);
        }

        $schedule = DonationSchedule::create([
            'user_id' => $user->id,
            'full_name' => $validated['full_name'],
            'age' => $validated['age'],
            'sex' => $validated['sex'],
            'blood_type' => $validated['blood_type'],
            'contact_number' => $validated['contact_number'],
            'email' => $validated['email'],
            'home_address' => $validated['home_address'],
            'donation_type' => $validated['donation_type'],
            'hospital_name' => $validated['hospital_name'] ?? null,
            'preferred_date' => $validated['preferred_date'],
            'preferred_time' => $validated['preferred_time'],
            'collection_address' => $validated['collection_address'] ?? null,

            // Keep muna natin para compatible sa current schema/form mo
            'donated_last_3_months' => $validated['donated_last_3_months'] === 'yes',
            'has_medical_conditions' => $validated['has_medical_conditions'] === 'yes',
            'medical_condition_details' => $validated['medical_condition_details'] ?? null,
            'taking_medications' => $validated['taking_medications'] === 'yes',
            'medication_details' => $validated['medication_details'] ?? null,
            'additional_notes' => $validated['additional_notes'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your blood donation request has been successfully submitted.',
            'data' => [
                'id' => $schedule->id,
                'status' => $schedule->status,
            ]
        ]);
    }

    public function apiHealthcareIndex(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'healthcare') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.'
            ], 403);
        }

        $schedules = DonationSchedule::orderBy('preferred_date')
            ->orderBy('preferred_time')
            ->get();

        return response()->json([
            'success' => true,
            'total' => $schedules->count(),
            'data' => $schedules,
        ]);
    }

    public function apiUpdateStatus(Request $request, $id)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'healthcare') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,approved,completed,cancelled'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $schedule = DonationSchedule::findOrFail($id);
        $schedule->status = $request->status;
        $schedule->save();

        return response()->json([
            'success' => true,
            'message' => 'Schedule status updated successfully.',
            'data' => $schedule,
        ]);
    }
}