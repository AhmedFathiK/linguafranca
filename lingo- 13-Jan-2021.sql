/*
 Navicat Premium Data Transfer

 Source Server         : My sile
 Source Server Type    : MySQL
 Source Server Version : 100417
 Source Host           : localhost:3306
 Source Schema         : lingo

 Target Server Type    : MySQL
 Target Server Version : 100417
 File Encoding         : 65001

 Date: 13/01/2021 18:55:34
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for courses
-- ----------------------------
DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '/images/no-image.png',
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'In progress',
  `difficulty` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'Easy',
  `creator` int(11) NULL DEFAULT NULL,
  `created_at` timestamp(0) NULL DEFAULT NULL,
  `updated_at` timestamp(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 8 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of courses
-- ----------------------------
INSERT INTO `courses` VALUES (6, 'Present simple', 'Present simple Present simple Present simple Present simple Present simple Present simple Present simple Present simple Present simple Present simple Present simple Present simple Present simple Present simple Present simple Present simp', '/public/uploads/courses/2021-Jan-04/1609765262_French-2-512.png', 'Completed', 'easy', 3, NULL, '2021-01-09 22:01:35');
INSERT INTO `courses` VALUES (7, 'Lingua franca', 'يجب منع العضو من تعديل بيانات عضو اخر له نفس الدور و الصلاحياتيجب منع العضو من تعديل بيانات عضو اخر له نفس الدور و الصلاحياتيجب منع العضو من تعديل بيانات عضو اخر له نفس الدور و الصلاحيات', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-05 16:38:19', '2021-01-05 16:38:19');

-- ----------------------------
-- Table structure for files
-- ----------------------------
DROP TABLE IF EXISTS `files`;
CREATE TABLE `files`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type` varchar(10000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `user` int(11) NULL DEFAULT NULL,
  `updated_at` timestamp(0) NULL DEFAULT NULL,
  `created_at` timestamp(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of files
-- ----------------------------
INSERT INTO `files` VALUES (1, '1609723278_French-2-512.png', '/public/uploads/courses/2021-Jan-04/1609723278_French-2-512.png', 'image', 3, '2021-01-04 01:21:18', '2021-01-04 01:21:18');
INSERT INTO `files` VALUES (2, '1609723357_French-2-512.png', '/public/uploads/courses/2021-Jan-04/1609723357_French-2-512.png', 'image', 15, '2021-01-04 01:22:37', '2021-01-04 01:22:37');
INSERT INTO `files` VALUES (3, '1609723389_French-2-512.png', '/public/uploads/courses/2021-Jan-04/1609723389_French-2-512.png', 'image', 15, '2021-01-04 01:23:09', '2021-01-04 01:23:09');
INSERT INTO `files` VALUES (4, '1609723407_english.png', '/public/uploads/courses/2021-Jan-04/1609723407_english.png', 'image', 15, '2021-01-04 01:23:27', '2021-01-04 01:23:27');
INSERT INTO `files` VALUES (5, '1609765262_French-2-512.png', '/public/uploads/courses/2021-Jan-04/1609765262_French-2-512.png', 'image', 15, '2021-01-04 13:01:02', '2021-01-04 13:01:02');
INSERT INTO `files` VALUES (6, '1609864699_english.png', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'image', 3, '2021-01-05 16:38:19', '2021-01-05 16:38:19');

-- ----------------------------
-- Table structure for lessons
-- ----------------------------
DROP TABLE IF EXISTS `lessons`;
CREATE TABLE `lessons`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'No title',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'No description',
  `text` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `image` varchar(10000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT './images/no-image.png',
  `unlocked_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT 'This field is an array in which the quizzes that can open this lesson',
  `pass_all_quizzes` tinyint(11) NULL DEFAULT 0 COMMENT 'should students pass all the quizzes it\'s unlocked by',
  `level_id` int(11) NOT NULL COMMENT 'the level in which the lesson exists',
  `lesson_order` int(11) NOT NULL,
  `quizzes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '[]' COMMENT 'the quizzes with which the student tests what he learned',
  `created_at` timestamp(0) NULL DEFAULT NULL,
  `updated_at` timestamp(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 49 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of lessons
-- ----------------------------
INSERT INTO `lessons` VALUES (35, 'الدرس الأول - صفات وضمائر الملكية', 'ستتعلم في هذا الدرس كيف تتحدث عن ملكية شخص لشيء ما ستتعلم في ها الدرس كيف تتحدث عن ملكية شخص لشيء ما', NULL, 'https://www.onlinemathlearning.com/image-files/possessive-pronouns-adjectives.png', '[\"0\"]', 0, 1, 1, '[\"1\"]', NULL, NULL);
INSERT INTO `lessons` VALUES (36, 'الدرس الثاني - أدوات النكرة', 'ستجد في هذا الدرس كيف نستخدم صيغة النكرة في اللغة الإنجليزية', NULL, 'https://www.mindmeister.com/images/download/35803207', '[\"0\"]', 0, 2, 2, '[\"2\"]', NULL, NULL);
INSERT INTO `lessons` VALUES (48, 'Present simple ', 'Grammer', NULL, 'content://com.android.chrome.FileProvider/images/screenshot/16030036239241923880563.jpg', '[\"0\"]', 1, 1, 1, '[]', NULL, NULL);

-- ----------------------------
-- Table structure for levels
-- ----------------------------
DROP TABLE IF EXISTS `levels`;
CREATE TABLE `levels`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `course_id` int(11) NULL DEFAULT NULL,
  `unlocked_by` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NULL,
  `exam` int(11) NULL DEFAULT NULL,
  `created_at` timestamp(0) NULL DEFAULT NULL,
  `updated_at` timestamp(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 25 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of levels
-- ----------------------------
INSERT INTO `levels` VALUES (24, 'Level 2', 6, '0', 3, '2021-01-11 20:40:50', '2021-01-11 20:54:58');
INSERT INTO `levels` VALUES (23, 'Level 3', 7, '0', -1, '2021-01-11 20:39:25', '2021-01-11 20:39:25');
INSERT INTO `levels` VALUES (22, 'Level 2', 7, '2', -1, '2021-01-11 20:39:18', '2021-01-11 20:39:44');
INSERT INTO `levels` VALUES (21, 'Level 1', 7, '0', -1, '2021-01-11 20:39:14', '2021-01-11 20:39:14');
INSERT INTO `levels` VALUES (20, 'Level 10', 6, '0', -1, '2021-01-11 20:34:08', '2021-01-11 20:34:25');

-- ----------------------------
-- Table structure for logs
-- ----------------------------
DROP TABLE IF EXISTS `logs`;
CREATE TABLE `logs`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `action` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `done_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `page_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `updated_at` timestamp(0) NULL DEFAULT NULL,
  `created_at` timestamp(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for questions
-- ----------------------------
DROP TABLE IF EXISTS `questions`;
CREATE TABLE `questions`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tags` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'Question',
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `comment_right` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `comment_wrong` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `points` int(255) NULL DEFAULT 0,
  `instructor` int(11) NOT NULL,
  `answered_right_times` int(11) NULL DEFAULT 0,
  `total_answered_times` int(11) NULL DEFAULT 0,
  `difficulty` int(255) NULL DEFAULT 0,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 37 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of questions
-- ----------------------------
INSERT INTO `questions` VALUES (26, '<p>I want ........ phone.</p>', '[\"possession\",\"possessive adjectives\",\"beginners\",\"your\"]', 'اختر الصيغة الصحيحة للتحدث عن الملكية', 'multiple_choice_question', 'شاطر (ة)', 'هنا نحتاج أن نستخدم كلمة your بسبب وجود اسم يليها و بالتالي ستكون صيغة الملكية )هاتفك(', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (25, '<p>He lives in ............ house.</p>', '[\"beginners\",\"possessive adjectives\",\"her\",\"possession\"]', 'اختر الصيغة الصحيحة للتحدث عن الملكية', 'multiple_choice_question', 'ممتاز!', 'هنا نحتاج أن نستخدم كلمة her بسبب وجود اسم يليها و بالتالي ستكون صيغة الملكية )منزلها(', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (24, '<p>That coat is ...........</p>', '[\"possession\",\"possessive pronouns\",\"beginners\",\"mine\"]', 'اختر الصيغة الصحيحة للتحدث عن الملكية', 'multiple_choice_question', 'أحسنت', 'تذكر أن mine معناها خاصتي أو ملكي', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (21, '<p>This car is .........</p>', '[\"possession\",\"possessive pronouns\",\"beginners\",\"mine\"]', 'اختر الصيغة الصحيحة للتحدث عن ملكية السيارة', 'multiple_choice_question', 'شاطر (ة)', 'تذكر أن mine معناها خاصتي أو ملكي', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (27, '<p>She cooks .............. food.</p>', '[\"possession\",\"possessive adjectives\",\"beginners\",\"our\"]', 'اختر الصيغة الصحيحة للتحدث عن الملكية', 'multiple_choice_question', 'ممتاز!', 'هنا نحتاج أن نستخدم كلمة our بسبب وجود اسم يليها و بالتالي ستكون صيغة الملكية )طعامنا(', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (23, '<p>The coffe is ........</p>', '[\"possession\",\"possessive pronouns\",\"beginners\",\"mine\"]', 'اختر الصيغة الصحيحة للتحدث عن الملكية', 'multiple_choice_question', 'أحسنت! استمر.', 'تذكر أن mine معناها خاصتي أو ملكي', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (22, '<p>Is this cup .........?</p>', '[\"possession\",\"possessive pronouns\",\"beginners\",\"yours\"]', 'اختر الصيغة الصحيحة للسؤال عن ملكية الفنجان', 'multiple_choice_question', 'أحسنت.', 'تذكر ان yours معناها خاصتك، خاصتكم', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (28, '<p>Don\'t stand on ............ foot.</p>', '[\"possession\",\"possessive adjectives\",\"beginners\",\"my\"]', 'اختر الصيغة الصحيحة للتحدث عن الملكية', 'multiple_choice_question', '', 'هنا نحتاج أن نستخدم كلمة my بسبب وجود اسم يليها و بالتالي ستكون صيغة الملكية (قدمي)', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (29, '<p>Is this ............. coffe?</p>', '[\"possession\",\"possessive adjectives\",\"beginners\",\"their\"]', 'اختر الصيغة الصحيحة للتحدث عن الملكية', 'multiple_choice_question', 'أحسنت! استمر في التقدم!', 'هنا نحتاج أن نستخدم كلمة their بسبب وجود اسم يليها و بالتالي ستكون صيغة الملكية )قهوتهم(', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (30, '<p>Is the flat ........?</p>', '[\"possessive pronouns\",\"possession\",\"beginners\",\"his\"]', 'Question', 'multiple_choice_question', 'عمل رائع!', 'تذكر أن his يمكن استخدامها كضمير وسيكون معناها خاصته أو ملكه', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (31, '<p align=\"center\"><img src=\"https://cdn.imgbin.com/14/24/5/imgbin-love-couple-drawing-romance-hug-cartoon-couple-warm-boy-and-girl-15uPBEVjrW2J2Rbhu5pVw1rNa.jpg\" alt=\"\" width=\"194\" height=\"224\" /></p>\r\n<p align=\"center\">Sara has ...... new boyfriend.</p>', '[\"articles\",\"a\",\"indefinite articles\",\"beginners\"]', 'إختر الأداة الصحيحة', 'multiple_choice_question', 'رائع!', 'هنا كلمة boyfriend تكون اسم نكرة مفرد ولا تبدأ بصوت الهمزة ولذلك يجب أن نضع قبلها a.', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (32, '<p align=\"center\"><img src=\"https://w7.pngwing.com/pngs/429/974/png-transparent-cinema-film-pink-tv-movie-theater-television-text-cartoon.png\" alt=\"\" width=\"262\" height=\"205\" /></p>\r\n<p align=\"center\">This is .......... nice film.</p>', '[\"indefinite articles\",\"articles\",\"a\",\"beginners\"]', 'Question', 'multiple_choice_question', 'رائع!', 'هنا كلمة film تكون اسم نكرة مفرد والصفة التي تسبقها لا تبدأ بصوت الهمزة ولذلك يجب أن نضع قبلها a.', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (33, '<p align=\"center\"><img src=\"https://image.freepik.com/free-vector/beach-cartoon-illustration_1196-552.jpg\" alt=\"\" width=\"263\" height=\"188\" /></p>\r\n<p align=\"center\">This is .......... beautiful place.</p>', '[\"indefinite articles\",\"beginners\",\"a\",\"articles\"]', 'إختر الأداة الصحيحة', 'multiple_choice_question', 'أحسنت', 'هنا كلمة place تكون اسم نكرة مفرد والصفة التي تسبقها لا تبدأ بصوت الهمزة ولذلك يجب أن نضع قبلها a.', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (34, '<p align=\"center\"><img src=\"https://w7.pngwing.com/pngs/913/845/png-transparent-teacher-student-cartoon-cartoon-teacher-cartoon-character-cartoons-fictional-character.png\" alt=\"\" width=\"198\" height=\"172\" /></p>\r\n<p align=\"center\">She is .......... teacher.</p>', '[\"indefinite articles\",\"articles\",\"a\"]', 'إختر الأداة الصحيحة', 'multiple_choice_question', 'أحسنت! تقوم بعمل رائع.', 'هنا كلمة teacher تكون اسم نكرة مفرد ولا تبدأ بصوت الهمزة ولذلك يجب أن نضع قبلها a.', 1, 3, 0, 0, 0);
INSERT INTO `questions` VALUES (35, '<p>.... Rita and Angela live in manchester?</p>', '[\"\"]', 'Choose the corect answer', 'multiple_choice_question', '', '', 1, 15, 0, 0, 0);
INSERT INTO `questions` VALUES (36, '<p dir=\"rtl\">Hello! Hi!</p>\r\n<p dir=\"rtl\">نستخدم كلمتي \"hello\" و \"Hi\" لإلقاء التحية على الناس</p>', '[\"Level 1\",\"Greetings\",\"Lesson 1\"]', 'صحيح أم خطأ؟', 'true_false_question', '<span dir=\"rtl\">كلمة \"Hi\" لها معنى مماثل لكلمة \"Hello\" ولكنها أكثر عفوية</span>', '<span dir=\"rtl\">كلمة \"Hi\" لها معنى مماثل لكلمة \"Hello\" ولكنها أكثر عفوية</span>', 1, 3, 0, 0, 0);

-- ----------------------------
-- Table structure for quizzes
-- ----------------------------
DROP TABLE IF EXISTS `quizzes`;
CREATE TABLE `quizzes`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `unlocked_by` int(255) NULL DEFAULT 0,
  `show_comments` tinyint(1) NULL DEFAULT 0,
  `show_previous` tinyint(1) NULL DEFAULT 0,
  `show_statistics` tinyint(255) NULL DEFAULT 0,
  `show_answers` tinyint(255) NULL DEFAULT 0,
  `should_answer_all_right` tinyint(1) NULL DEFAULT NULL COMMENT 'this makes the quiz not passable until all the questions\' answers are right',
  `retake` tinyint(1) NULL DEFAULT 0,
  `limited_questions_num` int(11) NULL DEFAULT 0,
  `limited_time` int(11) NULL DEFAULT 0,
  `shuffle_questions` tinyint(255) NULL DEFAULT 0,
  `shuffle_answers` tinyint(255) NULL DEFAULT 0,
  `creator_id` int(11) NULL DEFAULT NULL,
  `average_score` decimal(65, 2) NOT NULL DEFAULT 0 COMMENT 'the score that makes the student pass the quiz',
  `updated_at` timestamp(0) NULL DEFAULT NULL,
  `created_at` timestamp(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of quizzes
-- ----------------------------
INSERT INTO `quizzes` VALUES (1, 'اختبار عن صيغة الملكية', 0, 0, 1, 1, 1, NULL, 1, 0, 0, 1, 0, 3, 100.00, NULL, NULL);
INSERT INTO `quizzes` VALUES (2, 'إختبار عن أدوات النكرة', 0, 1, 1, 1, 0, NULL, 1, 0, NULL, 1, 0, 3, 100.00, NULL, NULL);
INSERT INTO `quizzes` VALUES (3, 'Leveleee', 0, 0, 0, 1, 1, NULL, 1, 0, 0, 1, 1, 15, 0.00, NULL, NULL);
INSERT INTO `quizzes` VALUES (4, 'Greetings', 0, 1, 0, 1, 1, NULL, 1, 0, 0, 0, 0, 3, 0.00, NULL, NULL);

-- ----------------------------
-- Table structure for quizzes_questions
-- ----------------------------
DROP TABLE IF EXISTS `quizzes_questions`;
CREATE TABLE `quizzes_questions`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quiz_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 33 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of quizzes_questions
-- ----------------------------
INSERT INTO `quizzes_questions` VALUES (24, 1, 28);
INSERT INTO `quizzes_questions` VALUES (23, 1, 27);
INSERT INTO `quizzes_questions` VALUES (22, 1, 26);
INSERT INTO `quizzes_questions` VALUES (21, 1, 25);
INSERT INTO `quizzes_questions` VALUES (19, 1, 23);
INSERT INTO `quizzes_questions` VALUES (18, 1, 22);
INSERT INTO `quizzes_questions` VALUES (17, 1, 21);
INSERT INTO `quizzes_questions` VALUES (20, 1, 24);
INSERT INTO `quizzes_questions` VALUES (25, 1, 29);
INSERT INTO `quizzes_questions` VALUES (26, 1, 30);
INSERT INTO `quizzes_questions` VALUES (27, 2, 34);
INSERT INTO `quizzes_questions` VALUES (28, 2, 33);
INSERT INTO `quizzes_questions` VALUES (29, 2, 32);
INSERT INTO `quizzes_questions` VALUES (30, 2, 31);
INSERT INTO `quizzes_questions` VALUES (31, 3, 35);
INSERT INTO `quizzes_questions` VALUES (32, 4, 36);

-- ----------------------------
-- Table structure for roles
-- ----------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `permissions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `authority` int(11) NULL DEFAULT 10101996,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of roles
-- ----------------------------
INSERT INTO `roles` VALUES (1, 'Teacher', '[\"view_courses\",\"extend_courses\",\"view_users\"]', 3);
INSERT INTO `roles` VALUES (2, 'SuperAdmin', '[\"view_categories\",\"add_categories\",\"edit_categories\",\"delete_categories\",\"view_courses\",\"add_courses\",\"edit_courses\",\"delete_courses\",\"view_users\",\"add_users\",\"edit_users\",\"suspend_users\",\"add_roles\",\"edit_roles\",\"view_roles\",\"delete_roles\",\"assign_roles\"]', 1);
INSERT INTO `roles` VALUES (3, 'Supervisor', '[\"view_courses\",\"add_courses\",\"edit_courses\",\"delete_courses\",\"extend_courses\",\"view_users\",\"add_users\",\"edit_users\"]', 2);

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `surname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` int(11) NOT NULL DEFAULT 0,
  `timezone` int(11) NULL DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '/images/avatar.png',
  `language` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT 'en',
  `learning_time` bigint(11) NULL DEFAULT 0,
  `suspended` tinyint(255) NULL DEFAULT 0,
  `availability` tinyint(1) NULL DEFAULT 0,
  `created_at` timestamp(0) NULL DEFAULT NULL,
  `updated_at` timestamp(0) NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 18 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (3, 'Ahmed', 'Fathi', '$2y$10$yhnN/h4UnCFt/3KrirXayef590mfU/q3IAJD/vRKaa.Glono8mIwa', 'e.elghamed@gmail.com', 2, NULL, '/images/avatar.png', '1', 119995, 0, 0, NULL, NULL);
INSERT INTO `users` VALUES (13, 'Asmaa', 'Beheery', '$2y$10$jja7Vu2TbQUlyChnbXHoFe5JnnzH1fKU7fRSh1x9m5KCXfywaWWDa', 'e.elghamed1@yahoo.com', 3, NULL, '', '1', 665, 0, 0, NULL, '2021-01-12 10:40:11');
INSERT INTO `users` VALUES (14, 'Ahmed', 'Ramzi', '$2y$10$yhnN/h4UnCFt/3KrirXayef590mfU/q3IAJD/vRKaa.Glono8mIwa', 'e.elghamed@yahoo.com', 1, NULL, '/images/avatar.png', '2', 4410, 0, 1, NULL, '2021-01-12 01:37:28');
INSERT INTO `users` VALUES (15, 'Noura', 'Halawa', '$2y$10$yhnN/h4UnCFt/3KrirXayef590mfU/q3IAJD/vRKaa.Glono8mIwa', 'nonokal400@gmail.com', 3, NULL, '/images/avatar.png', '1', 2070, 0, 1, NULL, '2021-01-12 01:28:02');
INSERT INTO `users` VALUES (16, 'Taha', 'Mohamed', '$2y$10$eHyOYMvlHV5vxG383VMbDud0nqhGUfAaaYphL8IqST5/Q2iSBM2Yq', 'taha.bushido1@gmail.com', 1, NULL, '/images/avatar.png', '1', 35, 0, 1, NULL, '2021-01-12 01:26:08');
INSERT INTO `users` VALUES (17, 'Omar', 'Fathi', '$2y$10$mq/F3nbjmrFUTCgDbq0ZH.lVGZw1cTWts9cwqhXwH61DpIJEtB2oK', 'omar@yahoo.com', 1, NULL, '/images/avatar.png', 'en', 0, 0, 0, '2021-01-05 13:10:13', '2021-01-12 01:26:11');

SET FOREIGN_KEY_CHECKS = 1;
