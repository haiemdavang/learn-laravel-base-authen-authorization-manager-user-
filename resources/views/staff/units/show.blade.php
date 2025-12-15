@extends('staff.layout')

@section('title', $unit->name)

@section('content')
<div class="card">
    <div style="margin-bottom: 30px;">
        <a href="{{ route('staff.units.index') }}" style="color: #667eea; text-decoration: none; font-size: 14px;">
            ← Back to Units
        </a>
    </div>

    <div style="display: flex; align-items: start; gap: 20px; margin-bottom: 30px;">
        <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 40px; flex-shrink: 0;">
            🏢
        </div>
        <div style="flex: 1;">
            <h1 class="page-title" style="margin-bottom: 10px;">{{ $unit->name }}</h1>
            <p style="color: #666; font-size: 16px;">
                <strong>Department:</strong> {{ $unit->department->name ?? 'N/A' }}
            </p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
        @can('viewSecret', $unit)
            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #667eea;">
                <h3 style="color: #667eea; font-size: 14px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">Secret Table</h3>
                <p style="color: #333; font-size: 18px; font-weight: 600;">{{ $unit->secret_table ?? 'N/A' }}</p>
            </div>

            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #28a745;">
                <h3 style="color: #28a745; font-size: 14px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">Secret Info 1</h3>
                <p style="color: #333; font-size: 18px; font-weight: 600;">{{ $unit->secret_info1 ?? 'N/A' }}</p>
            </div>

            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #ffc107;">
                <h3 style="color: #ffc107; font-size: 14px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">Secret Info 2</h3>
                <p style="color: #333; font-size: 18px; font-weight: 600;">{{ $unit->secret_info2 ?? 'N/A' }}</p>
            </div>
            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #dc3545;">
            <h3 style="color: #dc3545; font-size: 14px; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">Total Members</h3>
            <p style="color: #333; font-size: 18px; font-weight: 600;">{{ $unit->users->count() }}</p>
        </div>
        @else
            <div style="grid-column: 1 / -1; background: #fff3cd; padding: 20px; border-radius: 8px; border-left: 4px solid #ffc107; text-align: center;">
                <p style="color: #856404; font-style: italic; font-size: 16px; margin: 0;">
                    🔒 Bạn không có quyền xem thông tin này
                </p>
            </div>
        @endcan

        
    </div>

    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px;">
        <h3 style="color: #333; margin-bottom: 20px; font-size: 20px;">Unit Members</h3>
        
        @if($unit->users->count() > 0)
        <div style="display: grid; gap: 15px;">
            @foreach($unit->users as $user)
            <div style="background: white; padding: 15px; border-radius: 8px; border: 1px solid #dee2e6; display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 45px; height: 45px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 18px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h4 style="color: #333; margin-bottom: 3px; font-size: 16px;">{{ $user->name }}</h4>
                        <p style="color: #666; font-size: 13px; margin: 0;">{{ $user->email }}</p>
                    </div>
                </div>
                <div style="text-align: right;">
                    <span style="background: #667eea; color: white; padding: 4px 12px; border-radius: 12px; font-size: 12px; display: inline-block; margin-bottom: 5px;">
                        {{ $user->role->name }}
                    </span>
                    <p style="color: #999; font-size: 12px; margin: 0;">Level {{ $user->role->level }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div style="text-align: center; padding: 40px; color: #999;">
            <div style="font-size: 36px; margin-bottom: 10px;">👥</div>
            <p>No members in this unit yet</p>
        </div>
        @endif
    </div>
</div>
@endsection
