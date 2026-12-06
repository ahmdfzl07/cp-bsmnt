@if ($orgRoots->isNotEmpty())
    <div class="space-y-12">
        @foreach ($orgRoots as $root)
            <div class="flex flex-col items-center">
                <!-- Level 1: Komisaris / Top Root -->
                <div class="w-full max-w-sm rounded-2xl border-2 border-amber-400/70 bg-slate-900 p-5 text-white shadow-lg">
                    <div class="flex items-center gap-4">
                        @if ($root->photo_path)
                            <img src="{{ asset('storage/' . $root->photo_path) }}" alt="{{ $root->person_name }}" class="h-14 w-14 rounded-full border-2 border-amber-400 object-cover shrink-0">
                        @else
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-amber-400/20 text-base font-extrabold text-amber-300 border border-amber-400/50">
                                {{ $root->initials() }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <span class="inline-block rounded-md bg-amber-400/20 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-amber-300">
                                {{ $root->position_title }}
                            </span>
                            <h3 class="mt-1 text-base font-bold text-white truncate">{{ $root->person_name }}</h3>
                            @if ($root->division)
                                <div class="text-xs text-slate-400">{{ $root->division }}</div>
                            @endif
                        </div>
                    </div>
                    @if ($root->description)
                        <p class="mt-3 border-t border-slate-800 pt-3 text-xs leading-relaxed text-slate-300">{{ $root->description }}</p>
                    @endif
                </div>

                @if ($root->activeChildren->isNotEmpty())
                    <!-- Connector Down -->
                    <div class="h-8 w-0.5 bg-slate-300"></div>

                    @foreach ($root->activeChildren as $exec)
                        <!-- Level 2: Direktur -->
                        <div class="w-full max-w-sm rounded-2xl border-2 border-sky-500 bg-white p-5 shadow-md">
                            <div class="flex items-center gap-4">
                                @if ($exec->photo_path)
                                    <img src="{{ asset('storage/' . $exec->photo_path) }}" alt="{{ $exec->person_name }}" class="h-14 w-14 rounded-full border-2 border-sky-500 object-cover shrink-0">
                                @else
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-sky-50 text-base font-extrabold text-sky-700 border border-sky-200">
                                        {{ $exec->initials() }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <span class="inline-block rounded-md bg-sky-600 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-white">
                                        {{ $exec->position_title }}
                                    </span>
                                    <h3 class="mt-1 text-base font-bold text-slate-900 truncate">{{ $exec->person_name }}</h3>
                                    @if ($exec->division)
                                        <div class="text-xs text-slate-500">{{ $exec->division }}</div>
                                    @endif
                                </div>
                            </div>
                            @if ($exec->description)
                                <p class="mt-3 border-t border-slate-100 pt-3 text-xs leading-relaxed text-slate-600">{{ $exec->description }}</p>
                            @endif
                        </div>

                        @if ($exec->activeChildren->isNotEmpty())
                            @php
                                $count = $exec->activeChildren->count();
                                $gridCols = match (true) {
                                    $count === 1 => 'lg:grid-cols-1 max-w-sm',
                                    $count === 2 => 'sm:grid-cols-2 max-w-3xl',
                                    $count === 3 => 'sm:grid-cols-2 lg:grid-cols-3 max-w-5xl',
                                    $count === 4 => 'sm:grid-cols-2 lg:grid-cols-4 max-w-6xl',
                                    default => 'sm:grid-cols-2 lg:grid-cols-5 w-full',
                                };
                            @endphp

                            <!-- Vertical stem from Direktur -->
                            <div class="h-8 w-0.5 bg-slate-300"></div>

                            <!-- Horizontal distribution bar on desktop -->
                            @if ($count > 1)
                                <div class="hidden lg:block w-4/5 border-t-2 border-slate-300"></div>
                            @endif

                            <!-- Level 3: Divisions (Akuntansi, HR, Programmer, IT Support, Jaringan) -->
                            <div class="grid gap-5 pt-2 lg:pt-0 {{ $gridCols }}">
                                @foreach ($exec->activeChildren as $dept)
                                    <div class="flex flex-col items-center">
                                        @if ($count > 1)
                                            <div class="hidden lg:block h-6 w-0.5 bg-slate-300"></div>
                                        @endif

                                        <div class="w-full h-full flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-sky-300 hover:shadow-md transition">
                                            <div>
                                                <div class="flex items-center gap-3">
                                                    @if ($dept->photo_path)
                                                        <img src="{{ asset('storage/' . $dept->photo_path) }}" alt="{{ $dept->person_name }}" class="h-11 w-11 rounded-full border border-slate-200 object-cover shrink-0">
                                                    @else
                                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-sky-400">
                                                            {{ $dept->initials() }}
                                                        </div>
                                                    @endif
                                                    <div class="min-w-0">
                                                        <span class="inline-block rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-700">
                                                            {{ $dept->position_title }}
                                                        </span>
                                                        <h4 class="mt-0.5 text-sm font-bold text-slate-900 leading-snug">{{ $dept->person_name }}</h4>
                                                    </div>
                                                </div>

                                                @if ($dept->division)
                                                    <div class="mt-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                                        {{ $dept->division }}
                                                    </div>
                                                @endif

                                                @if ($dept->description)
                                                    <p class="mt-2 text-xs leading-relaxed text-slate-600">{{ $dept->description }}</p>
                                                @endif
                                            </div>

                                            @if ($dept->activeChildren->isNotEmpty())
                                                <div class="mt-4 space-y-2 border-t border-slate-100 pt-3">
                                                    @foreach ($dept->activeChildren as $staff)
                                                        <div class="rounded-lg bg-slate-50 px-3 py-2 text-xs">
                                                            <div class="font-bold text-slate-800">{{ $staff->position_title }}</div>
                                                            <div class="text-slate-600">{{ $staff->person_name }}</div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>
        @endforeach
    </div>
@else
    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
        Struktur organisasi belum diisi. Silakan kelola melalui panel admin.
    </div>
@endif
