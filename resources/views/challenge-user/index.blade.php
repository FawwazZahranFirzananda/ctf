@extends('layouts.layouts-horizontal')
@section('title') Challenges @endsection
@section('css')
    <style>
        .filter-card {
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .filter-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            margin-left: 0.5rem;
        }
        .filter-badge .btn-close {
            margin-left: 0.25rem;
            font-size: 0.5rem;
            padding: 0.125rem;
        }
        .filter-badge .btn-close:hover {
            opacity: 1;
        }
        .challenge-card {
            transition: all 0.3s ease;
            margin-bottom: 20px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #e0e0e0;
            position: relative;
        }
        .challenge-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .challenge-difficulty-easy {
            border-left: 5px solid #28a745;
        }
        .challenge-difficulty-medium {
            border-left: 5px solid #ffc107;
        }
        .challenge-difficulty-hard {
            border-left: 5px solid #dc3545;
        }
        .solved-badge {
            position: absolute;
            top: 10px;
            right: 10px;
        }
        .difficulty-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: bold;
        }
        .difficulty-badge-modal {
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: bold;
            display: inline-block;
            white-space: nowrap;
        }
        .difficulty-easy {
            background-color: #28a745;
        }
        .difficulty-medium {
            background-color: #ffc107;
        }
        .difficulty-hard {
            background-color: #dc3545;
        }
    </style>
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Challenges @endslot
        @slot('title') All Challenges @endslot
    @endcomponent

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card filter-card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 d-flex align-items-center">
                            <div>
                                <label for="category" class="form-label">Category</label>
                                <select name="category" id="category" class="form-select">
                                    <option value="all">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-center">
                            <div>
                                <label for="difficulty" class="form-label">Difficulty</label>
                                <select name="difficulty" id="difficulty" class="form-select">
                                    <option value="all">All Difficulties</option>
                                    <option value="easy" {{ request('difficulty') == 'easy' ? 'selected' : '' }}>Easy</option>
                                    <option value="medium" {{ request('difficulty') == 'medium' ? 'selected' : '' }} @if($userSkillLevel == 'beginner') disabled @endif>Medium</option>
                                    <option value="hard" {{ request('difficulty') == 'hard' ? 'selected' : '' }} @if(in_array($userSkillLevel, ['beginner', 'intermediate'])) disabled @endif>Hard</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-center">
                            <div>
                                <label for="solved" class="form-label">Status</label>
                                <select name="solved" id="solved" class="form-select">
                                    <option value="all" {{ request('solved') == 'all' ? 'selected' : '' }}>All Challenges</option>
                                    <option value="solved" {{ request('solved') == 'solved' ? 'selected' : '' }}>Solved</option>
                                    <option value="unsolved" {{ request('solved') == 'unsolved' ? 'selected' : '' }}>Unsolved</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="active-filters" class="mb-3"></div>

    @if($challenges->count() > 0)
    <div class="row">
        @foreach($challenges as $challenge)
            @php
                $difficultyClass = 'difficulty-' . strtolower($challenge->difficulty);
                $isSolved = auth()->user()->submissions()
                                    ->where('challenge_id', $challenge->id)
                                    ->where('is_correct', 1)
                                    ->exists();
            @endphp
            <div class="col-md-4">
                <div class="card challenge-card challenge-difficulty-{{ strtolower($challenge->difficulty) }}">
                    @if($isSolved)
                        <span class="badge bg-success solved-badge">Solved</span>
                    @endif
                    <span class="difficulty-badge {{ $difficultyClass }}">
                        {{ ucfirst($challenge->difficulty) }}
                    </span>
                    <div class="card-body mt-4">
                        <h5 class="card-title">{{ $challenge->title }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">
                            {{ $challenge->category->category_name ?? 'Uncategorized' }} • {{ $challenge->points }} pts
                        </h6>
                        <p class="card-text">{{ Str::limit($challenge->description, 100) }}</p>

                        @if($isSolved)
                            <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                data-bs-target="#challengeModal"
                                data-id="{{ $challenge->id }}"
                                data-title="{{ $challenge->title }}"
                                data-points="{{ $challenge->points }}"
                                data-description="{{ $challenge->description }}"
                                data-difficulty="{{ $challenge->difficulty }}"
                                data-file="{{ $challenge->file_url }}"
                                data-solved="1">
                                <i class="fas fa-check-circle me-1"></i> View Solved
                            </button>
                        @else
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                data-bs-target="#challengeModal"
                                data-id="{{ $challenge->id }}"
                                data-title="{{ $challenge->title }}"
                                data-points="{{ $challenge->points }}"
                                data-description="{{ $challenge->description }}"
                                data-difficulty="{{ $challenge->difficulty }}"
                                data-file="{{ $challenge->file_url }}"
                                data-solved="0">
                                View Challenge
                            </button>
                        @endif

                        <span class="float-end">
                            <small class="text-muted">{{ $challenge->solved_count }} solves</small>
                        </span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <h4 class="text-muted"><i class="ri-search-line fs-1"></i></h4>
                    <h4>No challenges found matching your filters</h4>
                    <p class="text-muted">Try adjusting your filter criteria or check back later for new challenges.</p>
                    <a href="{{ route('challenges.index') }}" class="btn btn-primary mt-2">Reset All Filters</a>
                </div>
            </div>
        </div>
    </div>
@endif

    <div class="modal fade" id="challengeModal" tabindex="-1" aria-labelledby="challengeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="challengeModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Points:</strong> <span id="challengePoints"></span>
                        </div>
                        <div class="col-md-4 d-flex align-items-center">
                            <strong class="me-2">Difficulty:</strong>
                            <span id="challengeDifficulty" class="difficulty-badge-modal"></span>
                        </div>
                    </div>
                    <div class="mb-3" id="fileDownloadWrapper" style="display: none;">
                         <strong>Attachment:</strong>
                         <div class="border p-2 rounded bg-light">
                             <a href="#" id="fileDownloadLink" class="btn btn-sm btn-outline-primary" download>
                                <span id="fileDownloadName"></span>
                             </a>
                             <small id="fileSize" class="text-muted ms-2"></small>
                         </div>
                    </div>
                    <div class="mb-3">
                        <strong>Description:</strong>
                        <div id="challengeDescription" class="mt-2 border-start border-2 border-primary ps-3"></div>
                    </div>

                    <div id="solvedMessage" class="mt-3 text-center d-none">
                        <div class="alert alert-soft-success">You have already solved this challenge!</div>
                    </div>

                    <form id="flagForm" class="d-none">
                        @csrf
                        <input type="hidden" name="challenge_id" id="modalChallengeId">
                        <div class="input-group">
                             <span class="input-group-text">
                                 <i class="ri-flag-fill"></i>
                             </span>
                            <input type="text" class="form-control" id="flagInput" name="flag" placeholder="flag{...}" required>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>

                    <div id="resultMessage" class="mt-3 text-center"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- Removed unused JS assets for clarity --}}
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script>
        function getFileIcon(extension) {
            const iconMap = {
                'pdf': '<i class="ri-file-pdf-line me-2"></i>',
                'doc': '<i class="ri-file-word-line me-2"></i>',
                'docx': '<i class="ri-file-word-line me-2"></i>',
                'xls': '<i class="ri-file-excel-line me-2"></i>',
                'xlsx': '<i class="ri-file-excel-line me-2"></i>',
                'zip': '<i class="ri-file-zip-line me-2"></i>',
                'rar': '<i class="ri-file-zip-line me-2"></i>',
                'jpg': '<i class="ri-image-line me-2"></i>',
                'jpeg': '<i class="ri-image-line me-2"></i>',
                'png': '<i class="ri-image-line me-2"></i>',
                'txt': '<i class="ri-file-text-line me-2"></i>'
            };
            return iconMap[extension.toLowerCase()] || '<i class="ri-file-line me-2"></i>';
        }

        $(document).ready(function() {
            $('#challengeModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var challengeId = button.data('id');
                var challengeTitle = button.data('title');
                var challengePoints = button.data('points');
                var challengeDescription = button.data('description');
                var challengeDifficulty = button.data('difficulty');
                var isSolved = button.data('solved') == 1;
                var fileUrl = button.data('file');

                var modal = $(this);
                modal.find('.modal-title').text(challengeTitle);
                modal.find('#challengePoints').text(challengePoints + ' pts');
                modal.find('#challengeDescription').html(challengeDescription.replace(/\n/g, '<br>'));
                modal.find('#modalChallengeId').val(challengeId);
                modal.find('#resultMessage').empty();
                modal.find('#flagInput').val('');

                if (fileUrl) {
                    var fileName = fileUrl.split('/').pop();
                    var fileExtension = fileName.split('.').pop();
                    var fileIcon = getFileIcon(fileExtension);

                    $('#fileDownloadLink').attr({
                        'href': '{{ url("challenges/download") }}/' + fileName,
                        'download': fileName
                    });
                    $('#fileDownloadName').html(fileIcon + fileName);
                    $('#fileDownloadWrapper').show();
                } else {
                    $('#fileDownloadWrapper').hide();
                }

                var difficultyBadge = $('#challengeDifficulty');
                difficultyBadge.text(challengeDifficulty.charAt(0).toUpperCase() + challengeDifficulty.slice(1));
                difficultyBadge.removeClass('difficulty-easy difficulty-medium difficulty-hard').addClass('difficulty-' + challengeDifficulty.toLowerCase());

                if (isSolved) {
                    $('#solvedMessage').removeClass('d-none');
                    $('#flagForm').addClass('d-none');
                } else {
                    $('#solvedMessage').addClass('d-none');
                    $('#flagForm').removeClass('d-none');
                }
            });

            $('#flagForm').submit(function(e) {
                e.preventDefault();
                var form = $(this);
                var submitBtn = form.find('button[type="submit"]');
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...');

                $.ajax({
                    url: '{{ route("challenges.submit") }}',
                    type: 'POST',
                    data: form.serialize(),
                    success: function(response) {
                        if(response.success) {
                            $('#resultMessage').html('<div class="alert alert-success">' + response.message + '</div>');
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        } else {
                            $('#resultMessage').html('<div class="alert alert-danger">' + response.message + '</div>');
                            submitBtn.prop('disabled', false).text('Submit');
                        }
                    },
                    error: function(xhr) {
                        let errorMsg = 'An error occurred. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        $('#resultMessage').html('<div class="alert alert-danger">' + errorMsg + '</div>');
                        submitBtn.prop('disabled', false).text('Submit');
                    }
                });
            });

            // Auto-submit filter when a dropdown value changes
            $('#category, #difficulty, #solved').change(function() {
                let url = new URL(window.location.href);
                let params = url.searchParams;

                params.set('category', $('#category').val());
                params.set('difficulty', $('#difficulty').val());
                params.set('solved', $('#solved').val());

                if ($('#category').val() === 'all') params.delete('category');
                if ($('#difficulty').val() === 'all') params.delete('difficulty');
                if ($('#solved').val() === 'all') params.delete('solved');

                window.location.href = url.pathname + '?' + params.toString();
            });

            // Function to display active filters as badges
            function highlightActiveFilters() {
                const container = $('#active-filters');
                container.empty();

                let hasFilters = false;

                const addBadge = (id, text) => {
                    hasFilters = true;
                    container.append(`
                        <span class="filter-badge badge bg-primary">
                            ${text}
                            <button type="button" class="btn-close btn-close-white ms-2" style="font-size: 0.6em;" onclick="clearFilter('${id}')"></button>
                        </span>
                    `);
                };

                if ($('#category').val() != 'all') {
                    addBadge('category', 'Category: ' + $('#category option:selected').text());
                }
                if ($('#difficulty').val() != 'all') {
                    addBadge('difficulty', 'Difficulty: ' + $('#difficulty option:selected').text());
                }
                if ($('#solved').val() != 'all') {
                    addBadge('solved', 'Status: ' + $('#solved option:selected').text());
                }

                if (hasFilters) {
                    container.append(`<a href="{{ route('challenges.index') }}" class="ms-2 text-decoration-underline">Reset All</a>`);
                }
            }

            highlightActiveFilters();
        });

        // Function to clear a specific filter
        function clearFilter(filterName) {
            $(`#${filterName}`).val('all').trigger('change');
        }
    </script>
@endsection
