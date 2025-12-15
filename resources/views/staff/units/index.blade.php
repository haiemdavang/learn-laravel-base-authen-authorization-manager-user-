@extends('staff.layout')

@section('title', 'Units')

@section('content')
<div class="card">
    <h1 class="page-title">Units Directory</h1>
    <p style="color: #666; margin-bottom: 10px;">
        @if(Auth::user()->role->level == 1)
            Viewing all units in the system
        @else
            Viewing units in your department: <strong>{{ Auth::user()->department->name ?? 'N/A' }}</strong>
        @endif
    </p>
    <p style="color: #999; font-size: 13px; margin-bottom: 30px;">
        {{ $units->count() }} unit(s) found
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
        @forelse($units as $unit)
        <a href="{{ route('staff.units.show', $unit) }}" style="text-decoration: none;">
            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border: 2px solid #e9ecef; transition: all 0.3s; cursor: pointer;">
                <div style="display: flex; align-items: start; gap: 15px; margin-bottom: 15px;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; flex-shrink: 0;">
                        🏢
                    </div>
                    <div style="flex: 1;">
                        <h3 style="color: #333; margin-bottom: 5px; font-size: 18px;">{{ $unit->name }}</h3>
                        <p style="color: #666; font-size: 13px; margin: 0;">
                            <strong>Department:</strong> {{ $unit->department->name ?? 'N/A' }}
                        </p>
                    </div>
                </div>
                
                <div style="padding-top: 15px; border-top: 1px solid #dee2e6;">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <span style="color: #667eea; font-size: 14px; font-weight: 500;">View Details →</span>
                        <span style="background: #667eea; color: white; padding: 4px 12px; border-radius: 12px; font-size: 12px;">
                            {{ $unit->users->count() }} Members
                        </span>
                    </div>
                </div>
            </div>
        </a>
        @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; color: #999;">
            <div style="font-size: 48px; margin-bottom: 15px;">📭</div>
            <p style="font-size: 18px;">No units available</p>
        </div>
        @endforelse
    </div>
</div>

<style>
    a > div:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.2);
        border-color: #667eea;
    }
</style>
@endsection
