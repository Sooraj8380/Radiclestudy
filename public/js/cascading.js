/**
 * Radicle Study - Cascading Dropdowns & Dynamic Filtering Engine
 * Enforces: Curriculum -> Grade -> Subject hierarchy everywhere
 */
window.RadicleCascading = (function () {
    // Dynamically detect base URL from the script src tag itself if available
    let detectedBaseUrl = '';
    try {
        const currentScript = document.currentScript || (function () {
            const scripts = document.getElementsByTagName('script');
            for (let i = scripts.length - 1; i >= 0; i--) {
                if (scripts[i].src && scripts[i].src.indexOf('cascading.js') !== -1) {
                    return scripts[i];
                }
            }
            return null;
        })();
        if (currentScript && currentScript.src) {
            const srcUrl = new URL(currentScript.src, window.location.href);
            detectedBaseUrl = srcUrl.origin + srcUrl.pathname.replace(/\/js\/cascading\.js.*$/i, '');
        }
    } catch (e) {
        // Fallback gracefully
    }

    function getEndpoint(routeKey, fallbackRelative) {
        if (typeof window !== 'undefined' && window.RadicleRoutes && window.RadicleRoutes[routeKey]) {
            return window.RadicleRoutes[routeKey];
        }
        if (typeof window !== 'undefined' && window.RadicleCascadingRoutes && window.RadicleCascadingRoutes[routeKey]) {
            return window.RadicleCascadingRoutes[routeKey];
        }
        if (detectedBaseUrl) {
            const cleanRel = fallbackRelative.startsWith('/') ? fallbackRelative : '/' + fallbackRelative;
            return detectedBaseUrl + cleanRel;
        }
        return fallbackRelative;
    }

    /**
     * Standard 3 or 4-tier Select Dropdowns (Curriculum -> Grade -> Subject -> Faculty)
     * e.g., in Batches, Filters, etc.
     */
    function initSelectChain(config) {
        const currSelect = typeof config.curriculumSelect === 'string'
            ? document.querySelector(config.curriculumSelect)
            : config.curriculumSelect;
        const gradeSelect = typeof config.gradeSelect === 'string'
            ? document.querySelector(config.gradeSelect)
            : config.gradeSelect;
        const subjSelect = typeof config.subjectSelect === 'string'
            ? document.querySelector(config.subjectSelect)
            : config.subjectSelect;
        const facultySelect = typeof config.facultySelect === 'string'
            ? document.querySelector(config.facultySelect)
            : config.facultySelect;

        if (!currSelect || !gradeSelect) return;

        const gradesUrl = config.gradesUrl || getEndpoint('cascadingGrades', '/api/cascading/grades');
        const subjectsUrl = config.subjectsUrl || getEndpoint('cascadingSubjects', '/api/cascading/subjects');
        const facultiesUrl = config.facultiesUrl || getEndpoint('cascadingFaculties', '/api/cascading/faculties');

        let curGrade = config.initialGrade || gradeSelect.value || '';
        let curSubj = config.initialSubject || (subjSelect ? subjSelect.value : '') || '';
        let curFaculty = config.initialFaculty || (facultySelect ? facultySelect.value : '') || '';

        function loadGrades(currValue, selectedGrade, onDone) {
            gradeSelect.innerHTML = '<option value="">Loading grades...</option>';
            gradeSelect.disabled = true;

            if (subjSelect) {
                subjSelect.innerHTML = '<option value="">Select Grade first</option>';
                subjSelect.disabled = true;
            }

            if (facultySelect) {
                facultySelect.innerHTML = '<option value="">Select Subject first</option>';
                facultySelect.disabled = true;
            }

            if (!currValue) {
                gradeSelect.innerHTML = '<option value="">Select Curriculum first</option>';
                gradeSelect.disabled = true;
                if (onDone) onDone();
                return;
            }

            fetch(`${gradesUrl}?curriculum=${encodeURIComponent(currValue)}`)
                .then(r => r.json())
                .then(grades => {
                    gradeSelect.innerHTML = '';
                    if (grades && grades.length > 0) {
                        gradeSelect.innerHTML = '<option value="">Select Grade</option>';
                        grades.forEach(g => {
                            const opt = document.createElement('option');
                            opt.value = config.useIds ? g.id : g.name;
                            opt.textContent = g.name;
                            if (selectedGrade && (opt.value == selectedGrade || g.name == selectedGrade)) {
                                opt.selected = true;
                            }
                            gradeSelect.appendChild(opt);
                        });
                        gradeSelect.disabled = false;
                    } else {
                        gradeSelect.innerHTML = '<option value="">No grades found for this curriculum</option>';
                        gradeSelect.disabled = true;
                    }
                    if (onDone) onDone();
                })
                .catch(err => {
                    console.error('Error fetching grades:', err);
                    gradeSelect.innerHTML = '<option value="">Error loading grades</option>';
                    if (onDone) onDone();
                });
        }

        function loadSubjects(currValue, gradeValue, selectedSubject, onDone) {
            if (!subjSelect) return;

            subjSelect.innerHTML = '<option value="">Loading subjects...</option>';
            subjSelect.disabled = true;

            if (facultySelect) {
                facultySelect.innerHTML = '<option value="">Select Subject first</option>';
                facultySelect.disabled = true;
            }

            if (!currValue || !gradeValue) {
                subjSelect.innerHTML = '<option value="">Select Grade first</option>';
                subjSelect.disabled = true;
                if (onDone) onDone();
                return;
            }

            fetch(`${subjectsUrl}?curriculum=${encodeURIComponent(currValue)}&grade=${encodeURIComponent(gradeValue)}`)
                .then(r => r.json())
                .then(subjects => {
                    subjSelect.innerHTML = '';
                    if (subjects && subjects.length > 0) {
                        subjSelect.innerHTML = '<option value="">Select Subject</option>';
                        subjects.forEach(s => {
                            const opt = document.createElement('option');
                            opt.value = config.useIds ? s.id : s.subject_name;
                            opt.textContent = s.subject_name;
                            if (selectedSubject && (opt.value == selectedSubject || s.subject_name == selectedSubject)) {
                                opt.selected = true;
                            }
                            subjSelect.appendChild(opt);
                        });
                        subjSelect.disabled = false;
                    } else {
                        subjSelect.innerHTML = '<option value="">No subjects found for this grade</option>';
                        subjSelect.disabled = true;
                    }
                    if (onDone) onDone();
                })
                .catch(err => {
                    console.error('Error fetching subjects:', err);
                    subjSelect.innerHTML = '<option value="">Error loading subjects</option>';
                    if (onDone) onDone();
                });
        }

        function loadFaculties(currValue, gradeValue, subjValue, selectedFaculty, onDone) {
            if (!facultySelect) return;

            facultySelect.innerHTML = '<option value="">Loading faculties...</option>';
            facultySelect.disabled = true;

            if (!currValue || !gradeValue || !subjValue) {
                facultySelect.innerHTML = '<option value="">Select Subject first</option>';
                facultySelect.disabled = true;
                if (onDone) onDone();
                return;
            }

            fetch(`${facultiesUrl}?curriculum=${encodeURIComponent(currValue)}&grade=${encodeURIComponent(gradeValue)}&subject=${encodeURIComponent(subjValue)}`)
                .then(r => r.json())
                .then(faculties => {
                    facultySelect.innerHTML = '';
                    if (faculties && faculties.length > 0) {
                        facultySelect.innerHTML = '<option value="">Select Faculty</option>';
                        faculties.forEach(f => {
                            const opt = document.createElement('option');
                            opt.value = f.id;
                            const qual = f.qualification ? ` - ${f.qualification}` : '';
                            opt.textContent = `${f.name} (${f.faculty_code})${qual}`;
                            if (selectedFaculty && (opt.value == selectedFaculty || f.id == selectedFaculty)) {
                                opt.selected = true;
                            }
                            facultySelect.appendChild(opt);
                        });
                        facultySelect.disabled = false;
                    } else {
                        facultySelect.innerHTML = '<option value="">No active faculty found for this Subject</option>';
                        facultySelect.disabled = false;
                    }
                    if (onDone) onDone();
                })
                .catch(err => {
                    console.error('Error fetching faculties:', err);
                    facultySelect.innerHTML = '<option value="">Error loading faculties</option>';
                    if (onDone) onDone();
                });
        }

        currSelect.addEventListener('change', function () {
            curGrade = '';
            curSubj = '';
            curFaculty = '';
            loadGrades(this.value, null, null);
        });

        gradeSelect.addEventListener('change', function () {
            curSubj = '';
            curFaculty = '';
            if (subjSelect) {
                loadSubjects(currSelect.value, this.value, null, null);
            }
        });

        if (subjSelect && facultySelect) {
            subjSelect.addEventListener('change', function () {
                curFaculty = '';
                loadFaculties(currSelect.value, gradeSelect.value, this.value, null, null);
            });
        }

        // Initialize state
        if (currSelect.value) {
            loadGrades(currSelect.value, curGrade, function () {
                if (gradeSelect.value && subjSelect) {
                    loadSubjects(currSelect.value, gradeSelect.value, curSubj, function () {
                        if (subjSelect.value && facultySelect) {
                            loadFaculties(currSelect.value, gradeSelect.value, subjSelect.value, curFaculty, null);
                        }
                    });
                }
            });
        } else {
            gradeSelect.innerHTML = '<option value="">Select Curriculum first</option>';
            gradeSelect.disabled = true;
            if (subjSelect) {
                subjSelect.innerHTML = '<option value="">Select Grade first</option>';
                subjSelect.disabled = true;
            }
            if (facultySelect) {
                facultySelect.innerHTML = '<option value="">Select Subject first</option>';
                facultySelect.disabled = true;
            }
        }
    }

    /**
     * Curriculum (Select) -> Grade (Select) -> Subjects (Checkbox List / Multiselect)
     * e.g., in Enquiry, Application, User forms
     */
    function initMultiselectChain(config) {
        const currSelect = typeof config.curriculumSelect === 'string'
            ? document.querySelector(config.curriculumSelect)
            : config.curriculumSelect;
        const gradeSelect = typeof config.gradeSelect === 'string'
            ? document.querySelector(config.gradeSelect)
            : config.gradeSelect;
        const subjContainer = typeof config.subjectsContainer === 'string'
            ? document.querySelector(config.subjectsContainer)
            : config.subjectsContainer;
        const placeholder = typeof config.placeholder === 'string'
            ? document.querySelector(config.placeholder)
            : config.placeholder;

        if (!currSelect || !gradeSelect || !subjContainer) return;

        const gradesUrl = config.gradesUrl || getEndpoint('cascadingGrades', '/api/cascading/grades');
        const subjectsUrl = config.subjectsUrl || getEndpoint('cascadingSubjects', '/api/cascading/subjects');
        const checkboxName = config.checkboxName || 'subjects[]';
        const checkboxClass = config.checkboxClass || 'subject-checkbox-opt';
        const itemClass = config.itemClass || 'multiselect-checkbox-item';

        let targetGrade = config.initialGrade || gradeSelect.value || '';
        let targetSubjects = Array.isArray(config.initialSubjects) ? config.initialSubjects : [];

        function updatePlaceholderText() {
            if (!placeholder) return;
            const checked = subjContainer.querySelectorAll(`input[name="${checkboxName}"]:checked`);
            if (checked.length === 0) {
                placeholder.textContent = config.defaultPlaceholder || 'Select Subjects';
                placeholder.classList.remove('has-value');
            } else if (checked.length <= 2) {
                const names = Array.from(checked).map(c => c.value);
                placeholder.textContent = names.join(', ');
                placeholder.classList.add('has-value');
            } else {
                placeholder.textContent = `${checked.length} Subjects Selected`;
                placeholder.classList.add('has-value');
            }

            if (typeof config.onSelectionChanged === 'function') {
                config.onSelectionChanged(checked);
            }
        }

        function loadGrades(currValue, selectedGrade, onDone) {
            gradeSelect.innerHTML = '<option value="">Loading grades...</option>';
            gradeSelect.disabled = true;

            subjContainer.innerHTML = '<div class="p-3 text-muted text-center fs-13">Please select a grade first</div>';
            if (placeholder) {
                placeholder.textContent = config.defaultPlaceholder || 'Select Subjects';
                placeholder.classList.remove('has-value');
            }

            if (!currValue) {
                gradeSelect.innerHTML = '<option value="">Select Curriculum first</option>';
                gradeSelect.disabled = true;
                if (onDone) onDone();
                return;
            }

            fetch(`${gradesUrl}?curriculum=${encodeURIComponent(currValue)}`)
                .then(r => r.json())
                .then(grades => {
                    gradeSelect.innerHTML = '';
                    if (grades && grades.length > 0) {
                        gradeSelect.innerHTML = '<option value="">Select Grade</option>';
                        grades.forEach(g => {
                            const opt = document.createElement('option');
                            opt.value = g.name;
                            opt.textContent = g.name;
                            if (selectedGrade && (g.name == selectedGrade || g.id == selectedGrade)) {
                                opt.selected = true;
                            }
                            gradeSelect.appendChild(opt);
                        });
                        gradeSelect.disabled = false;
                    } else {
                        gradeSelect.innerHTML = '<option value="">No grades found for this curriculum</option>';
                        gradeSelect.disabled = true;
                    }
                    if (onDone) onDone();
                })
                .catch(err => {
                    console.error('Error fetching grades:', err);
                    gradeSelect.innerHTML = '<option value="">Error loading grades</option>';
                    if (onDone) onDone();
                });
        }

        function loadSubjects(currValue, gradeValue, selectedSubjects, onDone) {
            subjContainer.innerHTML = '<div class="p-3 text-muted text-center fs-13"><i class="ti ti-loader ti-spin me-1"></i>Loading subjects...</div>';

            if (!currValue || !gradeValue) {
                subjContainer.innerHTML = '<div class="p-3 text-muted text-center fs-13">Please select a grade first</div>';
                updatePlaceholderText();
                if (onDone) onDone();
                return;
            }

            fetch(`${subjectsUrl}?curriculum=${encodeURIComponent(currValue)}&grade=${encodeURIComponent(gradeValue)}`)
                .then(r => r.json())
                .then(subjects => {
                    subjContainer.innerHTML = '';
                    if (subjects && subjects.length > 0) {
                        subjects.forEach(s => {
                            const label = document.createElement('label');
                            label.className = itemClass;

                            const input = document.createElement('input');
                            input.type = 'checkbox';
                            input.name = checkboxName;
                            input.className = checkboxClass;
                            input.value = s.subject_name;

                            if (selectedSubjects && selectedSubjects.includes(s.subject_name)) {
                                input.checked = true;
                            }

                            input.addEventListener('change', updatePlaceholderText);

                            const span = document.createElement('span');
                            span.textContent = s.subject_name;
                            if (s.subject_code) {
                                const codeSpan = document.createElement('small');
                                codeSpan.className = 'text-muted ms-1';
                                codeSpan.textContent = `(${s.subject_code})`;
                                span.appendChild(codeSpan);
                            }

                            label.appendChild(input);
                            label.appendChild(span);
                            subjContainer.appendChild(label);
                        });
                        updatePlaceholderText();
                    } else {
                        subjContainer.innerHTML = '<div class="p-3 text-muted text-center fs-13"><i class="ti ti-info-circle me-1"></i>No subjects available for this curriculum and grade</div>';
                        updatePlaceholderText();
                    }
                    if (onDone) onDone();
                })
                .catch(err => {
                    console.error('Error fetching subjects:', err);
                    subjContainer.innerHTML = '<div class="p-3 text-danger text-center fs-13">Error loading subjects</div>';
                    if (onDone) onDone();
                });
        }

        currSelect.addEventListener('change', function () {
            targetGrade = '';
            targetSubjects = [];
            loadGrades(this.value, null, null);
        });

        gradeSelect.addEventListener('change', function () {
            loadSubjects(currSelect.value, this.value, targetSubjects, function () {
                targetSubjects = []; // clear after initial use
            });
        });

        // Initialize state on load
        if (currSelect.value) {
            loadGrades(currSelect.value, targetGrade, function () {
                if (gradeSelect.value) {
                    loadSubjects(currSelect.value, gradeSelect.value, targetSubjects, null);
                }
            });
        } else {
            gradeSelect.disabled = true;
            gradeSelect.innerHTML = '<option value="">Select Curriculum first</option>';
            subjContainer.innerHTML = '<div class="p-3 text-muted text-center fs-13">Please select a curriculum first</div>';
            updatePlaceholderText();
        }
    }

    return {
        initSelectChain,
        initMultiselectChain
    };
})();
