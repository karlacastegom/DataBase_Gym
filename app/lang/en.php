<?php
return [
'app_name' => 'PowerFit Gym',
'nav_home' => 'Home', 'nav_members' => 'Members', 'nav_evals' => 'Assessments', 'nav_report' => 'JOIN report',
'lang_label' => 'Language', 'theme_toggle' => 'Switch light/dark theme',
'footer' => 'Academic project · CRUD with PHP, MySQL and Bootstrap 5',

'home_title' => 'Dashboard', 'home_sub' => 'Gym overview',
'stat_members' => 'Registered members', 'stat_active' => 'Active members', 'stat_evals' => 'Physical assessments', 'stat_trainers' => 'Trainers',
'latest_evals' => 'Latest assessments', 'go_members' => 'Manage members', 'go_evals' => 'Manage assessments', 'go_report' => 'View report',

'members_title' => 'Members', 'new_member' => 'New member', 'edit_member' => 'Edit member',
'evals_title' => 'Physical assessments', 'new_eval' => 'New assessment', 'edit_eval' => 'Edit assessment',
'report_title' => 'Members and assessments report', 'report_sub' => 'Result of a SQL query using JOIN across members, plans, trainers and assessments',
'report_summary' => 'Members per plan (JOIN + GROUP BY)', 'report_query' => 'SQL query used',

'search' => 'Search', 'search_ph' => 'Name, last name or email…', 'search_eval_ph' => 'Member first or last name…',
'filters' => 'Filters', 'apply' => 'Apply', 'clear' => 'Clear', 'all' => 'All', 'all_f' => 'All',
'date_from' => 'Joined from', 'date_to' => 'Joined until', 'eval_from' => 'Assessment from', 'eval_to' => 'Assessment until',
'results' => 'Results: %d', 'no_results' => 'No records match those criteria.', 'actions' => 'Actions',

'f_nombre' => 'First name', 'f_apellido_paterno' => 'Paternal last name', 'f_apellido_materno' => 'Maternal last name',
'f_fecha_nacimiento' => 'Date of birth', 'f_genero' => 'Gender', 'f_telefono' => 'Phone', 'f_email' => 'Email',
'f_direccion' => 'Address', 'f_fecha_inscripcion' => 'Enrollment date', 'f_estatus' => 'Status', 'f_plan' => 'Plan', 'f_entrenador' => 'Trainer',
'f_none' => '— No trainer —', 'f_choose' => '— Select —',
'f_socio' => 'Member', 'f_num' => '#', 'f_fecha' => 'Date', 'f_peso' => 'Weight (kg)', 'f_estatura' => 'Height (cm)',
'f_grasa' => 'Body fat %', 'f_presion' => 'Blood pressure', 'f_objetivo' => 'Goal', 'f_observaciones' => 'Notes', 'f_imc' => 'BMI',
'f_miembros' => 'Members', 'f_precio' => 'Monthly price', 'f_id' => 'ID',
'required_note' => 'Fields marked with * are required.',

'g_M' => 'Male', 'g_F' => 'Female', 'g_O' => 'Other',
's_activo' => 'Active', 's_inactivo' => 'Inactive', 's_suspendido' => 'Suspended',
'o_bajar_peso' => 'Lose weight', 'o_ganar_masa' => 'Build muscle', 'o_resistencia' => 'Endurance', 'o_salud' => 'General health',

'btn_save' => 'Save', 'btn_cancel' => 'Cancel', 'btn_edit' => 'Edit', 'btn_delete' => 'Delete', 'btn_add_eval' => 'Add assessment', 'btn_back' => 'Back',
'confirm_title' => 'Confirm deletion',
'confirm_member' => 'Member «%s» will be deleted. All of their physical assessments will be deleted too. This cannot be undone.',
'confirm_eval' => 'Assessment #%d of «%s» will be deleted. This cannot be undone.',
'confirm_ok' => 'Yes, delete',

'ok_created' => 'Record created successfully.', 'ok_updated' => 'Record updated successfully.', 'ok_deleted' => 'Record deleted successfully.',
'warn_deleted_cascade' => 'Member deleted along with %d physical assessment(s).',
'warn_validation' => 'Please check the highlighted fields: some data is invalid or missing.',
'err_csrf' => 'Invalid request (CSRF token). Please try again.',
'err_duplicate_email' => 'A member with that email address already exists.',
'err_generic' => 'An error occurred while processing the operation.',
'err_not_found' => 'The requested record does not exist.',

'v_required' => 'This field is required.', 'v_name' => 'Letters, spaces, dot, apostrophe or hyphen only (max. 60).',
'v_phone' => 'Phone with 10 to 15 characters (digits, +, -, spaces).', 'v_email' => 'Enter a valid email (max. 100).',
'v_date' => 'Invalid date.', 'v_age' => 'Age must be between 12 and 100 years.', 'v_date_future' => 'Invalid date or later than today.',
'v_max150' => 'Maximum 150 characters.', 'v_max255' => 'Maximum 255 characters.',
'v_weight' => 'Weight between 20 and 300 kg.', 'v_height' => 'Whole height between 100 and 250 cm.',
'v_fat' => 'Percentage between 2 and 60.', 'v_bp' => 'Expected format: 120/80.',
'page_prev' => 'Previous', 'page_next' => 'Next',
];
