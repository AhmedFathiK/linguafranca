<?php

return [

    'permissions' => [
        'branches' => [
            'view_branches'                 =>  'View Branches',
            'edit_branches'                 =>  'Edit Branches', // a person who can create, update, or delete branches
            'manage_branches'               =>  'Manage Branches', //for branch managers
        ],
        'general' => [
            'use_cp'                        => 'Use Control Panel',
            'update_site_settings'          => 'Update Site Settings',
            'view_dashboard_stats'          => 'View Dashboard Stats',
        ],
        'users' => [
            'view_users'                    => 'View Users',
            'view_suspended_users'          => 'View Suspended Users',
            'add_users'                     => 'Add Users',
            'edit_users'                    => 'Edit Users',
            'suspend_users'                 => 'Suspend Users',
            'follow_up'                     => 'Follow Up'
        ],        
        'leads' => [
            'view_leads'                    => 'View Leads',
            'add_leads'                     => 'Add Leads',
            'edit_leads'                    => 'Edit Leads',
            'follow_up_leads'               => 'Follow Up Leads',
            'view_leads_history'            => 'View Leads History',
            'delete_leads'                  => 'Delete Lead',
        ],
        'instructors' => [
            'view_instructors_sessions'     => 'View Instructors\' Sessions',
            'edit_instructors_sessions'     => 'Edit Instructors\' Sessions'
        ],
        'students' => [
            'enroll_courses_students'       => 'Enroll Courses Students',
            'change_student_course_level'   => 'Change Student\'s course level',
            'change_student_course_group'   => 'Change Student\'s course group',
            'change_student_course_branch'  => 'Change Student\'s course branch',
            'edit_student_course_manually'  => 'Edit Student Course Manually',
            'postpone_student_course'       => 'Postpone Student\'s course group',
            'rejoin_student_course'         => 'Rejoin a student to a course',
            'view_student_reports'          => 'View Student Reports',
            'edit_student_report'           => 'Edit Student Report',
            'delete_student_report'         => 'Delete Student Report',
            'reserve_student_exam'          => 'Reserve Exams To student',
            'apply_offers'                  => 'Apply Offers to Students',
            'pay_installments'              => 'Pay Installment',
        ],
        'roles' => [
            'add_roles'                     => 'Add Roles',
            'edit_roles'                    => 'Edit Roles',
            'view_roles'                    => 'View Roles',
            'delete_roles'                  => 'Delete Roles',
            'assign_roles'                  => 'Assign Roles'
        ],
        'gorups' => [
            'view_groups'                   => 'View Groups',
            'add_groups'                    => 'Add Groups',
            'edit_groups'                   => 'Edit Groups',
            'delete_groups'                 => 'Delete Groups',
            'view_groups'                   => 'View Groups',
            'view_groups_students'          => 'View Groups Students',
            'view_groups_stats'             => 'View Groups Stats',
            'edit_group_timeline'           => 'Edit Group Timeline',
            'view_groups_attendance'        => 'View Groups Attendance',
            'take_groups_attendance'        => 'Take Groups Attendance',
            'edit_old_attendance'           => 'Edit Old Attendance',
            'add_foreign_groups_posts'      => 'Add Posts to Foreign Groups',
            'edit_foreign_group_posts'      => 'Edit Foreign Group Posts',
            'delete_foreign_group_posts'    => 'Delete Foreign Group Posts',
        ],
        'courses' => [
            'view_courses'                  => 'View Courses',
            'view_courses_levels'           => 'View Courses Levels',
            'manage_courses_packages'       => 'Manage Courses Packages',
            'manage_courses_offers'         => 'Manage Courses Offers',
            'add_courses'                   => 'Add Courses',
            'edit_courses'                  => 'Edit Courses',
            'delete_courses'                => 'Delete Courses',
            'extend_courses'                => 'Extended Courses'
        ],
        'books' => [
            'view_books'                    => 'View Books',
            'add_books'                     => 'Add Books',
            'edit_books'                    => 'Edit Books',
            'issue_books'                   => 'Issue Books',
            'delete_books'                  => 'Delete Books',
        ],
        'dictionaries' => [
            'view_dictionaries'             => 'View Dictionaries',
            'add_dictionaries'              => 'Add Dictionaries',
            'edit_dictionaries'             => 'Edit Dictionaries',
            'extend_dictionaries'           => 'Extend Dictionaries',
        ],
        'questions' => [
            'view_questions'                => 'View Questions',
            'add_questions'                 => 'Add Questions',
            'edit_questions'                => 'Edit Questions',
            'delete_questions'              => 'Delete Questions',
            'extend_questions'              => 'Extend Questions',
        ],
        'quizzes' => [
            'view_quizzes'                  => 'View Quizzes',
            'add_quizzes'                   => 'Add Quizzes',
            'edit_quizzes'                  => 'Edit Quizzes',
            'extend_quizzes'                => 'Extend Quizzes',
            'delete_quizzes'                => 'Delete Quizzes',
            'edit_students_marks'           => 'Edit Students Marks',
            'view_students_taken_quizzes'   => 'View Students Taken Quizzes',
        ],
        'receipts' => [
            'add_receipts'                  => 'Add receipts',
            'view_receipts'                 => 'View receipts',
            'edit_receipts'                 => 'Edit Receipts',
            'delete_receipts'               => 'Delete Receipts'
        ],
        'finance' => [
            'view_daily_financial_report'   => 'View Daily Financial Report',
            'view_vouchers'                 => 'View Vouchers',
            'add_vouchers'                  => 'Add Vouchers',
            'edit_vouchers'                 => 'Edit Vouchers',
            'delete_vouchers'               => 'Delete Vouchers',
            'view_expenses'                 => 'View Expenses',
            'add_expenses'                  => 'Add Expenses',
            'edit_expenses'                 => 'Edit Expenses',
            'delete_expenses'               => 'Delete Expenses',
            'add_expenses_categories'       => 'Add Expenses Categories',
            'edit_expenses_categories'      => 'Edit Expenses Categories',
            'delete_expenses_categories'    => 'Delete Expenses Categories',
            'add_transactions'              => 'Add Transactions',
            'edit_transactions'             => 'Edit Transactions',
            'delete_transactions'           => 'Delete Transactions',
        ],
    ],

    'parts_of_speech' => [
        'adjective'             => 'adjective',
        'noun'                  => 'noun',
        'verb'                  => 'verb',
        'adverb'                => 'adverb',
        'conjunction'           => 'conjunction',
        'determiner'            => 'determiner',
        'number'                => 'number',
        'ordinal_number'        => 'ordinal number',
        'preposition'           => 'preposition',
        'predeterminer'         => 'predeterminer',
        'pronoun'               => 'pronoun',
        'prefix'                => 'prefix',
        'suffix'                => 'suffix',
        'exclamation'           => 'exclamation',
        'phrase'                => 'phrase',
        'idiom'                 => 'idiom',
        'proverb'               => 'proverb',
        'expression'            => 'expression',
        'sentence'              => 'sentence',
        'question'              => 'question'
    ],
    
    'default_questions_right_answers_comments' => [
        'Perfect!',
        'Splendid!',
        'Good job!',
        'Well done!',
        'Amazing!',
        'Thumbs up!',
        'You\'re doing great!',
        'Good!',
        'Very Good!',
        'Excellent!',
    ],

];
