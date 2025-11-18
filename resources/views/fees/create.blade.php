@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <h1 class="text-2xl font-bold mb-6">Create Fee Structure</h1>
    
    <form action="{{ route('fees.store') }}" method="POST" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Class -->
            <div>
                <label class="block text-sm font-medium mb-1">Class <span class="text-red-500">*</span></label>
                <select name="class_id" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Select Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Academic Year -->
            <div>
                <label class="block text-sm font-medium mb-1">Academic Year <span class="text-red-500">*</span></label>
                <select name="academic_year_id" required class="w-full px-3 py-2 border rounded-lg">
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}" {{ $year->is_current ? 'selected' : '' }}>
                            {{ $year->year_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Term -->
            <div>
                <label class="block text-sm font-medium mb-1">Term <span class="text-red-500">*</span></label>
                <select name="term_id" required class="w-full px-3 py-2 border rounded-lg">
                    @foreach($terms as $term)
                        <option value="{{ $term->id }}">{{ $term->term_name }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Fee Type -->
            <div>
                <label class="block text-sm font-medium mb-1">Fee Type <span class="text-red-500">*</span></label>
                <select name="fee_type" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="Tuition Fee">Tuition Fee</option>
                    <option value="Transport Fee">Transport Fee</option>
                    <option value="Library Fee">Library Fee</option>
                    <option value="Sports Fee">Sports Fee</option>
                    <option value="Examination Fee">Examination Fee</option>
                    <option value="Laboratory Fee">Laboratory Fee</option>
                    <option value="Computer Fee">Computer Fee</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            
            <!-- Amount -->
            <div>
                <label class="block text-sm font-medium mb-1">Amount <span class="text-red-500">*</span></label>
                <input type="number" name="amount" step="0.01" min="0" required 
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <!-- Due Date -->
            <div>
                <label class="block text-sm font-medium mb-1">Due Date <span class="text-red-500">*</span></label>
                <input type="date" name="due_date" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <!-- Description -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>
            
            <!-- Generate for Students -->
            <div class="md:col-span-2">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="generate_for_students" value="1" checked class="rounded">
                    <span class="text-sm">Automatically generate fees for all students in this class</span>
                </label>
            </div>
        </div>
        
        <div class="mt-6 flex gap-4">
            <button type="submit" class="px-6 py-2 bg-[#be9a6c] text-white rounded-lg hover:bg-[#a68558]">
                Create Fee Structure
            </button>
            <a href="{{ route('fees.index') }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection