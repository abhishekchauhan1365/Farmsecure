<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Claim Details') }} #{{ $claim->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="flex justify-between items-start bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">Claim #{{ $claim->id }}</h3>
                    <p class="text-gray-500 mt-1 text-sm">
                        Filed {{ $claim->created_at->diffForHumans() }}
                        &mdash; {{ $claim->created_at->format('M d, Y g:i A') }}
                    </p>
                    <p class="mt-2 text-sm text-gray-600">
                        Policy for <span class="font-semibold text-indigo-600">{{ $claim->policy->plan->crop_type ?? 'N/A' }}</span>
                        in <span class="font-semibold">{{ $claim->policy->plan->region ?? 'N/A' }}</span>
                    </p>
                </div>
                <div class="text-right">
                    <div class="mb-2"><x-status-badge :status="$claim->status" /></div>
                    @if($claim->status === 'Approved')
                        <p class="text-xs text-green-600 font-medium">Your claim was approved. Payout is being processed.</p>
                    @elseif($claim->status === 'Rejected')
                        <p class="text-xs text-red-500 font-medium">Your claim was not approved.</p>
                        @if($claim->remarks)
                            <p class="text-xs text-red-500 italic mt-1">Reason: {{ $claim->remarks }}</p>
                        @else
                            <p class="text-xs text-red-400 italic mt-1">No specific reason provided. Contact your provider.</p>
                        @endif
                    @elseif($claim->status === 'Submitted')
                        <p class="text-xs text-yellow-600 font-medium">Your claim is awaiting review by the provider.</p>
                    @elseif($claim->status === 'Under Review')
                        <p class="text-xs text-blue-600 font-medium">Your claim is currently being reviewed.</p>
                    @elseif($claim->status === 'field_verification')
                        <p class="text-xs text-purple-600 font-medium">A field inspection has been scheduled.</p>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Claim Info -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h4 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Damage Report</h4>
                    <div class="space-y-4">
                        <div>
                            <span class="block text-sm text-gray-500">Damage Type</span>
                            <span class="font-medium text-gray-800 capitalize">{{ $claim->damage_type }}</span>
                        </div>
                        <div>
                            <span class="block text-sm text-gray-500">Damage Percentage</span>
                            <span class="font-medium text-red-600">{{ $claim->damage_percentage }}%</span>
                        </div>
                        <div>
                            <span class="block text-sm text-gray-500">Calculated Payout Amount</span>
                            <span class="font-bold text-xl text-green-600">₹{{ number_format($claim->calculated_amount, 2) }}</span>
                            <p class="text-xs text-gray-400 mt-1">Based on {{ $claim->policy->plan->coverage }} max coverage</p>
                        </div>
                        <div>
                            <span class="block text-sm text-gray-500">Farmer Description</span>
                            <p class="text-gray-700 bg-gray-50 p-3 rounded text-sm mt-1 border">{{ $claim->description }}</p>
                        </div>

                        @if($claim->documents && $claim->documents->isNotEmpty())
                        <div class="mt-4 pt-4 border-t">
                            <span class="block text-sm text-gray-500 mb-2">Attached Evidence</span>
                            <div class="flex flex-wrap gap-3">
                                @foreach($claim->documents as $doc)
                                    <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-2 bg-indigo-50 text-indigo-700 text-sm font-medium rounded-lg border border-indigo-100 hover:bg-indigo-100 transition">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                        View Attached File
                                    </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @if(auth()->user()->role === 'proposer' && $claim->verification_flag)
                            <div class="mt-4 pt-4 border-t">
                                <span class="block text-sm text-gray-500 mb-2">Smart Verification Engine</span>
                                @if($claim->verification_flag === 'high_probability')
                                    <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded flex items-start">
                                        <svg class="w-5 h-5 mr-2 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <div class="text-sm">
                                            <span class="font-bold">High Probability:</span> {{ $claim->verification_reason }}
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded flex items-start">
                                        <svg class="w-5 h-5 mr-2 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        <div class="text-sm">
                                            <span class="font-bold">Suspicious:</span> {{ $claim->verification_reason }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Timeline -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h4 class="text-lg font-bold text-gray-800 mb-6 border-b pb-2">Processing Timeline</h4>
                    <div class="relative pl-4">
                        @if($claim->logs->isNotEmpty())
                            @foreach($claim->logs as $index => $log)
                                @php
                                    $isLast = $loop->last;
                                @endphp
                                <div class="mb-8 relative transition-all duration-300 transform {{ $isLast ? 'scale-105' : '' }}">
                                    <div class="absolute w-4 h-4 {{ $isLast ? 'bg-indigo-600 ring-4 ring-indigo-100' : 'bg-gray-300' }} rounded-full mt-1.5 -left-[1.4rem]"></div>
                                    @if(!$isLast)
                                        <div class="absolute w-0.5 h-full bg-gray-200 left-[-1.02rem] top-4"></div>
                                    @endif
                                    
                                    <div class="flex flex-col ml-2">
                                        <span class="font-bold {{ $isLast ? 'text-indigo-700' : 'text-gray-800' }}">{{ ucwords(str_replace('_', ' ', $log->status)) }}</span>
                                        <div class="flex items-center text-sm mt-1">
                                            <span class="text-gray-500 font-medium">{{ $log->created_at->format('M d, Y - g:i A') }}</span>
                                            <span class="mx-2 text-gray-300">•</span>
                                            <span class="text-indigo-400 text-xs">{{ $log->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-sm text-gray-500">No logs available.</p>
                        @endif
                    </div>
                </div>
            </div>
            @if(auth()->user()->role === 'proposer')
                <!-- Proposer Audit Panel -->
                <div class="glass-card rounded-2xl p-8 border border-slate-100 shadow-sm mt-6">
                    <h4 class="text-lg font-extrabold text-slate-900 mb-6 border-b border-slate-100 pb-3 flex items-center gap-2">
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#9a3845]"></span>
                        Insurer Claims Underwriting Audit Console
                    </h4>
                    <form method="POST" action="{{ route('proposer.claims.update', $claim->id) }}" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="status" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Claim Status</label>
                                <select name="status" id="status" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-[#9a3845] focus:ring-[#9a3845] sm:text-sm font-semibold py-2.5 text-slate-700 bg-white">
                                    <option value="Under Review" {{ $claim->status === 'Under Review' ? 'selected' : '' }}>Under Review</option>
                                    <option value="field_verification" {{ $claim->status === 'field_verification' ? 'selected' : '' }}>Field Verification</option>
                                    <option value="Approved" {{ $claim->status === 'Approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="Rejected" {{ $claim->status === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label for="remarks" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Underwriter Remarks / Audit Comments</label>
                                <input type="text" name="remarks" id="remarks" value="{{ old('remarks', $claim->remarks) }}" class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-[#9a3845] focus:ring-[#9a3845] sm:text-sm py-2.5 px-4 text-slate-700" placeholder="e.g. Verified crop damage matching coordinates. Releasing payout.">
                            </div>
                        </div>
                        <div class="flex justify-end pt-4">
                            <button type="submit" class="px-6 py-3 rounded-full bg-[#9a3845] hover:bg-[#852c38] text-white font-bold text-xs uppercase tracking-widest shadow-sm transition flex items-center justify-center gap-1.5 cursor-pointer">
                                Update Claim State
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </form>
                </div>
            @endif
            
        </div>
    </div>
</x-app-layout>
