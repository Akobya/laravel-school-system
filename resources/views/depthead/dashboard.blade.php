@extends('depthead.layout')

@section('content')
<div style="padding: 3rem 1.5rem; background-color: #f8fafc; min-height: 100vh;">
    <div style="max-width: 80rem; margin-left: auto; margin-right: auto;">
        
        <div style="background-color: #ffffff; border-radius: 12px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); padding: 1.5rem; margin-bottom: 1.5rem; display: flex; flex-direction: column; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #f1f5f9;">
            <div style="width: 100%;">
                <h2 style="font-size: 1.875rem; font-weight: 800; color: #0f172a; letter-spacing: -0.025em; margin: 0;">
                    {{ $department->name }} Dashboard
                </h2>
                <p style="font-size: 0.875rem; color: #64748b; margin-top: 0.25rem;">
                    Real-time oversight of your department's academic load and faculty activity.
                </p>
            </div>
            <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
                <a href="{{ route('depthead.courses.index') }}" style="padding: 0.5rem 1rem; background-color: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.875rem; font-weight: 600; color: #334155; text-decoration: none; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
                    Manage Courses
                </a>
                <a href="{{ route('depthead.courses.create') }}" style="padding: 0.5rem 1rem; background-color: #4f46e5; border: 1px solid transparent; border-radius: 6px; font-size: 0.875rem; font-weight: 600; color: #ffffff; text-decoration: none; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
                    + Add New Course
                </a>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
            
            <div style="background-color: #ffffff; padding: 1.5rem; border-radius: 16px; border: 1px solid #f1f5f9; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">Total Courses</p>
                    <p style="font-size: 2.25rem; font-weight: 800; color: #0f172a; margin: 0.5rem 0 0 0;">{{ $totalCourses }}</p>
                    <p style="font-size: 0.75rem; color: #94a3b8; margin: 0.25rem 0 0 0; font-weight: 500;">Registered units</p>
                </div>
                <div style="padding: 0.875rem; background-color: #e0e7ff; border-radius: 12px; color: #4f46e5; display: flex; align-items: center; justify-content: center;">
                    <svg style="width: 1.75rem; height: 1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
            </div>

            <div style="background-color: #ffffff; padding: 1.5rem; border-radius: 16px; border: 1px solid #f1f5f9; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">Total Teachers</p>
                    <p style="font-size: 2.25rem; font-weight: 800; color: #0f172a; margin: 0.5rem 0 0 0;">{{ $totalTeachers }}</p>
                    <p style="font-size: 0.75rem; color: #94a3b8; margin: 0.25rem 0 0 0; font-weight: 500;">Active faculty</p>
                </div>
                <div style="padding: 0.875rem; background-color: #dcfce7; border-radius: 12px; color: #16a34a; display: flex; align-items: center; justify-content: center;">
                    <svg style="width: 1.75rem; height: 1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>

            <div style="background-color: #ffffff; padding: 1.5rem; border-radius: 16px; border: 1px solid #f1f5f9; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">Total Students</p>
                    <p style="font-size: 2.25rem; font-weight: 800; color: #0f172a; margin: 0.5rem 0 0 0;">{{ $totalStudents }}</p>
                    <p style="font-size: 0.75rem; color: #94a3b8; margin: 0.25rem 0 0 0; font-weight: 500;">Students enrolled</p>
                </div>
                <div style="padding: 0.875rem; background-color: #eff6ff; border-radius: 12px; color: #2563eb; display: flex; align-items: center; justify-content: center;">
                    <svg style="width: 1.75rem; height: 1.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9-5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                    </svg>
                </div>
            </div>

            <div style="background-color: #ffffff; padding: 1.5rem; border-radius: 16px; border: 1px solid #f1f5f9; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">S/T Ratio</p>
                    <p style="font-size: 2.25rem; font-weight: 800; color: #0f172a; margin: 0.5rem 0 0 0;">{{ $studentTeacherRatio }}:1</p>
                    <p style="font-size: 0.75rem; color: #94a3b8; margin: 0.25rem 0 0 0; font-weight: 500;">Faculty workload</p>
                </div>
                <div style="padding: 0.875rem; background-color: #f3e8ff; border-radius: 12px; color: #9333ea; font-weight: 800; font-size: 1.5rem; width: 1.75rem; height: 1.75rem; display: flex; align-items: center; justify-content: center;">
                    ∑
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
            
            <div style="background-color: #ffffff; padding: 1.5rem; border-radius: 16px; border: 1px solid #f1f5f9; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); grid-column: span 2;">
                <h3 style="font-size: 1.125rem; font-weight: 800; color: #0f172a; padding-bottom: 1rem; border-bottom: 1px solid #f8fafc; margin-top: 0; margin-bottom: 1.25rem;">Department Load & Analytics</h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                    <div style="padding: 1.25rem; background-color: #f8fafc; border: 1px solid #f1f5f9; border-radius: 12px; height: 160px; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <span style="font-size: 0.65rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Average Credit Weight</span>
                            <p style="font-size: 2.5rem; font-weight: 900; color: #4338ca; margin: 0.5rem 0 0 0;">{{ number_format($averageCreditHours, 1) }}</p>
                        </div>
                        <p style="font-size: 0.75rem; color: #64748b; margin: 0; line-height: 1.4;">The average credit hours assigned across all courses.</p>
                    </div>

                    <div style="padding: 1.25rem; background-color: #f8fafc; border: 1px solid #f1f5f9; border-radius: 12px; height: 160px; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <span style="font-size: 0.65rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Active Cohorts</span>
                            <p style="font-size: 2.5rem; font-weight: 900; color: #059669; margin: 0.5rem 0 0 0;">{{ $coursesByBatch->count() }}</p>
                        </div>
                        <p style="font-size: 0.75rem; color: #64748b; margin: 0; line-height: 1.4;">Total active batches running courses.</p>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-top: 1.5rem; border-top: 1px solid #f1f5f9; padding-top: 1.5rem;">
                    <div>
                        <h4 style="font-size: 0.875rem; font-weight: 800; color: #1e293b; margin-top: 0; margin-bottom: 0.75rem;">Distribution by Level</h4>
                        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                            @forelse($coursesByLevel as $lvl)
                                <div style="display: flex; justify-content: space-between; align-items: center; background-color: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #f1f5f9;">
                                    <span style="font-size: 0.875rem; font-weight: 600; color: #334155;">Level {{ $lvl->level }}</span>
                                    <span style="font-size: 0.75rem; font-weight: 700; background-color: #e0e7ff; color: #4338ca; padding: 0.25rem 0.5rem; border-radius: 9999px;">{{ $lvl->count }} courses</span>
                                </div>
                            @empty
                                <div style="color: #94a3b8; font-size: 0.75rem; text-align: center; padding: 1.5rem 0;">No levels found.</div>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        <h4 style="font-size: 0.875rem; font-weight: 800; color: #1e293b; margin-top: 0; margin-bottom: 0.75rem;">Distribution by Batch</h4>
                        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                            @forelse($coursesByBatch as $batch)
                                <div style="display: flex; justify-content: space-between; align-items: center; background-color: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid #f1f5f9;">
                                    <span style="font-size: 0.875rem; font-weight: 600; color: #334155;">Batch {{ $batch->batch }}</span>
                                    <span style="font-size: 0.75rem; font-weight: 700; background-color: #dcfce7; color: #16a34a; padding: 0.25rem 0.5rem; border-radius: 9999px;">{{ $batch->count }} courses</span>
                                </div>
                            @empty
                                <div style="color: #94a3b8; font-size: 0.75rem; text-align: center; padding: 1.5rem 0;">No batches found.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div style="background-color: #ffffff; padding: 1.5rem; border-radius: 16px; border: 1px solid #f1f5f9; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h3 style="font-size: 1.125rem; font-weight: 800; color: #0f172a; padding-bottom: 1rem; border-bottom: 1px solid #f8fafc; margin-top: 0; margin-bottom: 1.25rem;">Recent Additions</h3>
                    
                    @if($recentCourses->isEmpty())
                        <div style="color: #94a3b8; text-align: center; padding: 3rem 0; font-size: 0.875rem;">
                            No recent courses recorded.
                        </div>
                    @else
                        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                            @foreach($recentCourses as $course)
                                <div style="padding: 0.875rem; background-color: #f8fafc; border: 1px solid #f1f5f9; border-radius: 10px; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <p style="font-size: 0.875rem; font-weight: 700; color: #1e293b; margin: 0;">{{ $course->course_name }}</p>
                                        <p style="font-size: 0.75rem; color: #94a3b8; margin: 0.25rem 0 0 0;">{{ $course->course_code }} • Level {{ $course->level }}</p>
                                    </div>
                                    <span style="font-size: 0.75rem; font-weight: 800; color: #4338ca; background-color: #e0e7ff; padding: 0.375rem 0.75rem; border-radius: 8px;">
                                        {{ $course->credit_hour }} Cr
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div style="border-top: 1px solid #f1f5f9; margin-top: 1.5rem; padding-top: 1rem;">
                    <a href="{{ route('depthead.courses.index') }}" style="display: block; width: 100%; text-align: center; font-size: 0.75rem; font-weight: 800; color: #4338ca; text-decoration: none; padding: 0.75rem 1rem; background-color: #f8fafc; border: 1px solid #f1f5f9; border-radius: 10px;">
                        View Full Course Catalog &rarr;
                    </a>
                </div>
            </div>
        </div>

        <div style="background-color: #ffffff; padding: 1.5rem; border-radius: 16px; border: 1px solid #f1f5f9; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); margin-bottom: 1.5rem;">
            <h3 style="font-size: 1.125rem; font-weight: 800; color: #0f172a; padding-bottom: 1rem; border-bottom: 1px solid #f8fafc; margin-top: 0; margin-bottom: 1.25rem;">Advanced Departmental Analytics</h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                
                <div>
                    <h4 style="font-size: 0.875rem; font-weight: 800; color: #1e293b; margin-top: 0; margin-bottom: 1rem;">Total Credits Weight by Level</h4>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        @foreach($coursesByLevel as $lvl)
                            <div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem; font-size: 0.75rem; font-weight: 700; color: #475569;">
                                    <span>Level {{ $lvl->level }}</span>
                                    <span>{{ $lvl->total_credits ?? 0 }} Credits</span>
                                </div>
                                <div style="width: 100%; height: 8px; background-color: #f1f5f9; border-radius: 9999px; overflow: hidden;">
                                    @php
                                        // Calculate percentage using the maximum value for width scaling
                                        $maxCredits = $coursesByLevel->max('total_credits') ?: 1;
                                        $percentage = min(100, (($lvl->total_credits ?? 0) / $maxCredits) * 100);
                                    @endphp
                                    <div style="width: {{ $percentage }}%; height: 100%; background-color: #4f46e5; border-radius: 9999px;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h4 style="font-size: 0.875rem; font-weight: 800; color: #1e293b; margin-top: 0; margin-bottom: 1rem;">Total Credits Weight by Batch</h4>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        @foreach($coursesByBatch as $batch)
                            <div>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem; font-size: 0.75rem; font-weight: 700; color: #475569;">
                                    <span>Batch {{ $batch->batch }}</span>
                                    <span>{{ $batch->total_credits ?? 0 }} Credits</span>
                                </div>
                                <div style="width: 100%; height: 8px; background-color: #f1f5f9; border-radius: 9999px; overflow: hidden;">
                                    @php
                                        $maxBatchCredits = $coursesByBatch->max('total_credits') ?: 1;
                                        $batchPercentage = min(100, (($batch->total_credits ?? 0) / $maxBatchCredits) * 100);
                                    @endphp
                                    <div style="width: {{ $batchPercentage }}%; height: 100%; background-color: #059669; border-radius: 9999px;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <div style="display: flex; justify-content: space-between; margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #f1f5f9; font-size: 0.75rem; color: #64748b;">
                <span>Total Courses Catalog Weight: <strong style="color: #0f172a;">{{ $totalCreditHours }} Credit Hours</strong></span>
                <span>Department Staff Ratio Indicator: <strong style="color: #4f46e5;">Optimized</strong></span>
            </div>
        </div>
        
    </div>
</div>
@endsection