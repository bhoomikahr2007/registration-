/**
 * Hassan Academic Portal - JavaScript & jQuery Interactive Layer
 * - 3D background mouse parallax & card tilt depth
 * - Responsive mobile menu & sticky header
 * - Lightbox photo preview for linked campus images
 * - Live campus & course filtering
 * - Dynamic campus -> course population & progress bar
 * - Real-time jQuery form validation & AJAX PHP submission
 * - Backend records search, filter, view modal & delete confirmation
 */

(function ($) {
    'use strict';

    $(function () {
        var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // 1. Sticky header shadow on scroll
        $(window).on('scroll', function () {
            if ($(this).scrollTop() > 24) {
                $('#siteHeader').addClass('scrolled');
            } else {
                $('#siteHeader').removeClass('scrolled');
            }
        });

        // 2. Mobile menu toggle
        $('#navToggle').on('click', function () {
            var $nav = $('#siteNav');
            var open = $nav.toggleClass('open').hasClass('open');
            $(this).attr('aria-expanded', open ? 'true' : 'false');
        });

        // 3. 3D Background Parallax Depth (follows cursor smoothly)
        if (!prefersReducedMotion && $('#bg3dLayer').length) {
            $(document).on('mousemove', function (e) {
                var xRatio = (e.clientX / window.innerWidth) - 0.5;
                var yRatio = (e.clientY / window.innerHeight) - 0.5;
                var moveX = (-xRatio * 24).toFixed(2);
                var moveY = (-yRatio * 18).toFixed(2);
                var rotY = (xRatio * 2.4).toFixed(2);
                var rotX = (-yRatio * 2.0).toFixed(2);
                $('#bg3dLayer').css(
                    'transform',
                    'translate3d(' + moveX + 'px,' + moveY + 'px,0) scale(1.08) rotateY(' + rotY + 'deg) rotateX(' + rotX + 'deg)'
                );
            });
        }

        // 4. 3D Tilt Hover on Campus Cards
        if (!prefersReducedMotion) {
            $('.tilt-card').on('mousemove', function (e) {
                var rect = this.getBoundingClientRect();
                var x = (e.clientX - rect.left) / rect.width - 0.5;
                var y = (e.clientY - rect.top) / rect.height - 0.5;
                var rotateY = (x * 7).toFixed(2);
                var rotateX = (-y * 7).toFixed(2);
                $(this).css('transform', 'perspective(900px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg) translateY(-4px)');
            }).on('mouseleave', function () {
                $(this).css('transform', '');
            });
        }

        // 5. Lightbox Photo Preview (for linked images)
        $(document).on('click', '.lightbox-trigger', function () {
            var $btn = $(this);
            $('#lightboxImg').attr('src', $btn.data('img')).attr('alt', $btn.data('title'));
            $('#lightboxTitle').text($btn.data('title') || '');
            $('#lightboxMeta').text($btn.data('meta') || '');
            $('#lightboxLink').attr('href', $btn.data('link') || '#');
            $('#lightboxModal').addClass('open').attr('aria-hidden', 'false');
        });

        $('#lightboxClose, #lightboxModal').on('click', function (e) {
            if (e.target === this) {
                $('#lightboxModal').removeClass('open').attr('aria-hidden', 'true');
            }
        });

        // 6. Campuses Page Category Filter
        $('#campusFilterBar').on('click', '.filter-chip', function () {
            var filter = $(this).data('filter');
            $('#campusFilterBar .filter-chip').removeClass('active');
            $(this).addClass('active');

            $('#campusGrid .campus-row').each(function () {
                var cat = $(this).data('category');
                if (filter === 'all' || cat === filter) {
                    $(this).stop(true, true).fadeIn(220);
                } else {
                    $(this).stop(true, true).fadeOut(160);
                }
            });
        });

        // 7. Courses Page Search & Filter
        function applyCourseFilters() {
            var campus = $('#courseFilterBar .filter-chip.active').data('campus') || 'all';
            var q = $.trim($('#courseSearch').val() || '').toLowerCase();
            var visibleCount = 0;

            $('#courseGrid .course-card').each(function () {
                var $card = $(this);
                var matchesCampus = (campus === 'all' || $card.data('campus') === campus);
                var matchesQuery = (!q || String($card.data('search')).indexOf(q) !== -1);
                if (matchesCampus && matchesQuery) {
                    $card.show();
                    visibleCount++;
                } else {
                    $card.hide();
                }
            });

            if (visibleCount === 0) {
                $('#courseEmpty').show();
            } else {
                $('#courseEmpty').hide();
            }
        }

        if ($('#courseGrid').length) {
            $('#courseFilterBar').on('click', '.filter-chip', function () {
                $('#courseFilterBar .filter-chip').removeClass('active');
                $(this).addClass('active');
                applyCourseFilters();
            });
            $('#courseSearch').on('input', applyCourseFilters);
            $('#courseResetBtn').on('click', function () {
                $('#courseSearch').val('');
                $('#courseFilterBar .filter-chip').removeClass('active').first().addClass('active');
                applyCourseFilters();
            });
        }

        // 8. Registration Form Enhancements (Dynamic Courses, Progress Bar, Validation, AJAX Submit)
        var $regForm = $('#registrationForm');
        if ($regForm.length && window.PORTAL_CAMPUSES) {
            var campuses = window.PORTAL_CAMPUSES;

            function populateCourses(campusId, preselectedCourse) {
                var $course = $('#course_name');
                $course.empty();

                if (!campusId || !campuses[campusId]) {
                    $course.append('<option value="">Select campus first</option>');
                    updateSidebarPreview('');
                    return;
                }

                $course.append('<option value="">Select a program</option>');
                $.each(campuses[campusId].courses, function (_, co) {
                    var selected = (preselectedCourse && preselectedCourse === co.name) ? ' selected' : '';
                    $course.append(
                        $('<option></option>')
                            .attr('value', co.name)
                            .prop('selected', !!selected)
                            .text(co.name + ' (' + co.duration + ')')
                    );
                });

                updateSidebarPreview(campusId);
            }

            function updateSidebarPreview(campusId) {
                var $box = $('#campusPreviewContent');
                if (!campusId || !campuses[campusId]) {
                    $box.html('<p class="muted">Select a college from the dropdown (or click a linked campus below) to preview its details and load matching programs.</p>');
                    return;
                }
                var c = campuses[campusId];
                var html = '' +
                    '<a href="campus-detail.php?id=' + encodeURIComponent(c.id) + '" class="sidebar-img-link">' +
                    '<img src="' + escapeAttr(c.image) + '" alt="' + escapeAttr(c.name) + '">' +
                    '</a>' +
                    '<h3>' + escapeHtml(c.name) + '</h3>' +
                    '<p>' + escapeHtml(c.location) + '</p>' +
                    '<a href="campus-detail.php?id=' + encodeURIComponent(c.id) + '" class="text-link">View Campus Details &rarr;</a>';
                $box.hide().html(html).fadeIn(220);
            }

            // Initialize if campus already selected
            var initialCampus = $('#campus_id').val();
            var initialCourse = $('#course_name').data('preselected') || $('#course_name').val();
            if (initialCampus) {
                populateCourses(initialCampus, initialCourse);
            }

            $('#campus_id').on('change', function () {
                populateCourses($(this).val(), '');
                updateProgress();
            });

            // Quick switch buttons in sidebar
            $('[data-select-campus]').on('click', function () {
                var cid = $(this).data('select-campus');
                $('#campus_id').val(cid).trigger('change');
                $('html, body').animate({ scrollTop: $('#campus_id').offset().top - 120 }, 250);
            });

            // Numeric sanitization for phone & pincode
            $('#phone, #guardian_phone, #pincode').on('input', function () {
                this.value = this.value.replace(/\D+/g, '');
            });

            // Character counter
            function updateNotesCount() {
                $('#notesCount').text(($('#notes').val() || '').length);
            }
            $('#notes').on('input', updateNotesCount);
            updateNotesCount();

            // Progress bar calculation
            var requiredSelectors = [
                '#full_name', '#dob', '#gender', '#email', '#phone',
                '#campus_id', '#course_name', '#qualification', '#percentage',
                '#guardian_name', '#guardian_phone', '#address', '#city',
                '#state', '#pincode', '#declaration'
            ];

            function updateProgress() {
                var filled = 0;
                $.each(requiredSelectors, function (_, sel) {
                    var $el = $(sel);
                    if ($el.is(':checkbox')) {
                        if ($el.is(':checked')) filled++;
                    } else if ($.trim($el.val() || '') !== '') {
                        filled++;
                    }
                });
                var pct = Math.round((filled / requiredSelectors.length) * 100);
                $('#progressPercent').text(pct + '%');
                $('#progressFill').css('width', pct + '%');
            }

            $regForm.on('input change', 'input, select, textarea', updateProgress);
            updateProgress();

            // Field-level validator
            function setFieldError(name, msg) {
                var $err = $('.field-error[data-for="' + name + '"]');
                var $field = $('[name="' + name + '"]');
                $err.text(msg || '');
                if (msg) {
                    $field.addClass('is-invalid').removeClass('is-valid');
                } else if ($field.is(':checkbox') ? $field.is(':checked') : $.trim($field.val() || '') !== '') {
                    $field.removeClass('is-invalid').addClass('is-valid');
                } else {
                    $field.removeClass('is-invalid is-valid');
                }
            }

            function validateRegistration() {
                var ok = true;
                var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

                function check(name, condition, message) {
                    if (!condition) {
                        setFieldError(name, message);
                        ok = false;
                    } else {
                        setFieldError(name, '');
                    }
                }

                check('full_name', $.trim($('#full_name').val()).length >= 3, 'Enter your full name (min 3 characters).');
                check('dob', !!$('#dob').val(), 'Select your date of birth.');
                check('gender', !!$('#gender').val(), 'Please select gender.');
                check('email', emailRe.test($.trim($('#email').val())), 'Enter a valid email address.');
                check('phone', /^\d{10}$/.test($('#phone').val()), 'Enter a 10-digit mobile number.');
                check('campus_id', !!$('#campus_id').val(), 'Please select a college campus.');
                check('course_name', !!$('#course_name').val(), 'Please select a course or program.');
                check('qualification', !!$('#qualification').val(), 'Please select your highest qualification.');

                var pctVal = parseFloat($('#percentage').val());
                check('percentage', !isNaN(pctVal) && pctVal >= 35 && pctVal <= 100, 'Enter a percentage between 35 and 100.');

                check('guardian_name', $.trim($('#guardian_name').val()).length >= 3, 'Enter parent or guardian name.');
                check('guardian_phone', /^\d{10}$/.test($('#guardian_phone').val()), 'Enter a 10-digit guardian phone number.');
                check('address', $.trim($('#address').val()).length >= 5, 'Enter your street address.');
                check('city', $.trim($('#city').val()).length >= 2, 'Enter your city or town.');
                check('state', $.trim($('#state').val()).length >= 2, 'Enter your state.');
                check('pincode', /^\d{6}$/.test($('#pincode').val()), 'Enter a valid 6-digit pincode.');
                check('declaration', $('#declaration').is(':checked'), 'Please accept the declaration to proceed.');

                return ok;
            }

            $regForm.on('reset', function () {
                setTimeout(function () {
                    $('.field-error').text('');
                    $('.form-control').removeClass('is-invalid is-valid');
                    $('#formAlert').hide().removeClass('alert-error alert-success').empty();
                    updateNotesCount();
                    updateProgress();
                }, 20);
            });

            // AJAX POST Submission to PHP Backend
            $regForm.on('submit', function (e) {
                e.preventDefault();
                var $alert = $('#formAlert');
                $alert.hide().removeClass('alert-error alert-success').empty();

                if (!validateRegistration()) {
                    $alert
                        .addClass('alert-error')
                        .html('<strong>Please fix the highlighted fields before submitting.</strong>')
                        .fadeIn(180);
                    var $firstErr = $regForm.find('.is-invalid').first();
                    if ($firstErr.length) {
                        $('html, body').animate({ scrollTop: $firstErr.offset().top - 120 }, 280);
                    }
                    return;
                }

                var $btn = $('#submitRegBtn');
                $btn.prop('disabled', true);
                $btn.find('.btn-label').hide();
                $btn.find('.btn-spinner').show();

                $.ajax({
                    url: $regForm.attr('action'),
                    method: 'POST',
                    data: $regForm.serialize(),
                    dataType: 'json',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                }).done(function (res) {
                    if (res && res.success) {
                        $alert
                            .addClass('alert-success')
                            .html('<strong>' + escapeHtml(res.message) + '</strong><br>Registration ID: <code>' + escapeHtml(res.reg_id) + '</code> &mdash; Redirecting to confirmation receipt...')
                            .fadeIn(200);
                        $('html, body').animate({ scrollTop: $alert.offset().top - 120 }, 220);
                        setTimeout(function () {
                            window.location.href = res.redirect || ('confirmation.php?ref=' + encodeURIComponent(res.reg_id));
                        }, 900);
                    } else {
                        showAjaxError((res && res.errors) ? res.errors : [(res && res.message) || 'Submission failed.']);
                    }
                }).fail(function (xhr) {
                    var msgs = ['Unable to reach the PHP server. Please try again.'];
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.errors && xhr.responseJSON.errors.length) {
                            msgs = xhr.responseJSON.errors;
                        } else if (xhr.responseJSON.message) {
                            msgs = [xhr.responseJSON.message];
                        }
                    }
                    showAjaxError(msgs);
                }).always(function () {
                    $btn.prop('disabled', false);
                    $btn.find('.btn-label').show();
                    $btn.find('.btn-spinner').hide();
                });

                function showAjaxError(list) {
                    var items = $.map(list, function (m) {
                        return '<li>' + escapeHtml(m) + '</li>';
                    }).join('');
                    $alert
                        .addClass('alert-error')
                        .html('<strong>Submission error:</strong><ul>' + items + '</ul>')
                        .fadeIn(200);
                    $('html, body').animate({ scrollTop: $alert.offset().top - 120 }, 220);
                }
            });
        }

        // 9. Records Page Live Search, Filter & Modal
        if ($('#recordsTable').length) {
            function filterRecords() {
                var campus = $('#recordFilterBar .filter-chip.active').data('campus') || 'all';
                var q = $.trim($('#recordSearch').val() || '').toLowerCase();
                var count = 0;

                $('#recordsTable tbody tr').each(function () {
                    var $tr = $(this);
                    var matchCampus = (campus === 'all' || $tr.data('campus') === campus);
                    var matchQ = (!q || String($tr.data('search')).indexOf(q) !== -1);
                    if (matchCampus && matchQ) {
                        $tr.show();
                        count++;
                    } else {
                        $tr.hide();
                    }
                });

                $('#recordNoMatch').toggle(count === 0);
            }

            $('#recordSearch').on('input', filterRecords);
            $('#recordFilterBar').on('click', '.filter-chip', function () {
                $('#recordFilterBar .filter-chip').removeClass('active');
                $(this).addClass('active');
                filterRecords();
            });

            // View Modal
            $(document).on('click', '.view-record-btn', function () {
                var rec = $(this).data('record');
                if (!rec) return;

                $('#modalRegTitle').text(rec.full_name + ' (' + rec.reg_id + ')');
                $('#modalReceiptLink').attr('href', 'confirmation.php?ref=' + encodeURIComponent(rec.reg_id));

                var fields = [
                    ['Registration ID', rec.reg_id],
                    ['Submitted At', rec.submitted_at + ' IST'],
                    ['Date of Birth', rec.dob],
                    ['Gender', rec.gender],
                    ['Email', rec.email],
                    ['Phone', rec.phone],
                    ['Campus', rec.campus_name],
                    ['Program', rec.course_name],
                    ['Qualification', rec.qualification],
                    ['Percentage', rec.percentage + '%'],
                    ['Guardian Name', rec.guardian_name],
                    ['Guardian Phone', rec.guardian_phone],
                    ['Address', rec.address + ', ' + rec.city + ', ' + rec.state + ' - ' + rec.pincode, true],
                ];
                if (rec.notes) {
                    fields.push(['Additional Notes', rec.notes, true]);
                }

                var html = $.map(fields, function (f) {
                    return '<div class="modal-item' + (f[2] ? ' full' : '') + '">' +
                        '<small>' + escapeHtml(f[0]) + '</small>' +
                        '<strong>' + escapeHtml(String(f[1] || '')) + '</strong>' +
                        '</div>';
                }).join('');

                $('#modalRegBody').html(html);
                $('#recordModal').addClass('open').attr('aria-hidden', 'false');
            });

            $('#recordModalClose, #recordModalCloseBtn, #recordModal').on('click', function (e) {
                if (e.target === this) {
                    $('#recordModal').removeClass('open').attr('aria-hidden', 'true');
                }
            });

            $('.delete-record-form').on('submit', function () {
                return window.confirm('Are you sure you want to delete this registration record from backend storage?');
            });
        }

        // 10. Contact Form AJAX Submission
        var $contactForm = $('#contactForm');
        if ($contactForm.length) {
            $contactForm.on('submit', function (e) {
                e.preventDefault();
                var $alert = $('#contactAlert');
                var $btn = $('#contactSubmitBtn');
                $alert.hide().removeClass('alert-success alert-error');
                $btn.prop('disabled', true).text('Sending...');

                $.ajax({
                    url: $contactForm.attr('action'),
                    method: 'POST',
                    data: $contactForm.serialize(),
                    dataType: 'json',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                }).done(function (res) {
                    if (res && res.success) {
                        $alert.addClass('alert-success').text(res.message).fadeIn(200);
                        $contactForm[0].reset();
                    } else {
                        $alert.addClass('alert-error').text((res && res.message) || 'Could not send message.').fadeIn(200);
                    }
                }).fail(function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Error submitting inquiry.';
                    $alert.addClass('alert-error').text(msg).fadeIn(200);
                }).always(function () {
                    $btn.prop('disabled', false).html('Send Message &rarr;');
                });
            });
        }

        // Close modals on Escape key
        $(document).on('keydown', function (e) {
            if (e.key === 'Escape') {
                $('#lightboxModal, #recordModal').removeClass('open').attr('aria-hidden', 'true');
            }
        });

        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, function (c) {
                return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
            });
        }

        function escapeAttr(str) {
            return escapeHtml(str);
        }
    });
})(jQuery);
