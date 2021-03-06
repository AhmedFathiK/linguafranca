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

 Date: 10/01/2021 00:08:49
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
  `text` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `image` varchar(10000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT './images/no-image.png',
  `unlocker` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT 'This field is an array in which the quizzes that can open this lesson',
  `level_id` int(11) NOT NULL COMMENT 'the level in which the lesson exists',
  `instructor` int(11) NULL DEFAULT NULL,
  `pass_all_exams` tinyint(11) NULL DEFAULT 0,
  `lesson_order` int(11) NOT NULL,
  `quizzes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '[]' COMMENT 'the quizzes with which the student test what he learned',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 49 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of lessons
-- ----------------------------
INSERT INTO `lessons` VALUES (35, 'الدرس الأول - صفات وضمائر الملكية', 'ستتعلم في ها الدرس كيفتتحدث عن ملكية شخص لشيء ما', '<p>&nbsp;</p>\r\n<table class=\"table dtable\" style=\"-webkit-font-smoothing: antialiased; border-spacing: 0px; min-width: 100%; margin: 20px 0px 25px; border-top: 2px solid #606888; color: #1d2a57; font-family: Arial, Helvetica, \'Hiragino Sans GB\', \'Microsoft YaHei\', \'WenQuanYi Micro Hei\', sans-serif; font-size: 16px; height: 504px;\">\r\n<thead class=\"thead dthead\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">\r\n<tr class=\"tr dtr\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; height: 63px;\">\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 332px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#3598DB\"><b>Personal pronouns - ضمائر شخصية</b></font></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 364px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#3598DB\"><b>possessive adjectives - صفات الملكية</b></font></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: 0px; border-right-color: #e5e4e9; height: 63px; width: 362px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#3598DB\"><b>possessive pronouns - ضمائر الملكية</b></font></p>\r\n</td>\r\n</tr>\r\n</thead>\r\n<tbody class=\"tbody dtbody\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">\r\n<tr class=\"tr dtr\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; height: 63px;\">\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 332px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">I (أنا)</i></font></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 364px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\"><font color=\"#BFEDD2\">my &gt;&gt;&gt; This is</font> <font color=\"#E67E23\">my </font><font color=\"#BFEDD2\">book. (هذا كتاب</font><font color=\"#E67E23\">ي</font><font color=\"#BFEDD2\">)</font></i></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: 0px; border-right-color: #e5e4e9; height: 63px; width: 362px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">mine&nbsp;</i><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">(خاصتي / ملكي)</i></font></p>\r\n</td>\r\n</tr>\r\n<tr class=\"tr dtr\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; height: 63px;\">\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 332px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">you</i> (أنت أو أنتم)&nbsp;</font></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 364px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">your</i></font><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\"><font color=\"#BFEDD2\"> &gt;&gt;&gt; This is</font> <font color=\"#E67E23\">your </font><font color=\"#BFEDD2\">book. (هذا كتاب</font><font color=\"#E67E23\">ك</font><font color=\"#BFEDD2\">)</font></i></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: 0px; border-right-color: #e5e4e9; height: 63px; width: 362px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">yours </i><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">(خاصتك / ملكك)</i></font></p>\r\n</td>\r\n</tr>\r\n<tr class=\"tr dtr\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; height: 63px;\">\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 332px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">he </i><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">(هو)</i></font></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 364px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">his</i></font><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\"><font color=\"#BFEDD2\"> &gt;&gt;&gt; This is</font> <font color=\"#E67E23\">his </font><font color=\"#BFEDD2\">book. (هذا كتاب</font><font color=\"#E67E23\">ه</font><font color=\"#BFEDD2\">)</font></i></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: 0px; border-right-color: #e5e4e9; height: 63px; width: 362px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">his&nbsp;</i><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">(خاصته / ملكه)</i></font></p>\r\n</td>\r\n</tr>\r\n<tr class=\"tr dtr\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; height: 63px;\">\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 332px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">she&nbsp;</i><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">(هي)</i></font></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 364px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">her </i></font><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\"><font color=\"#BFEDD2\">&gt;&gt;&gt; This is</font> <font color=\"#E67E23\">her </font><font color=\"#BFEDD2\">book. (هذا كتاب</font><font color=\"#E67E23\">ها</font><font color=\"#BFEDD2\">)</font></i></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: 0px; border-right-color: #e5e4e9; height: 63px; width: 362px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">hers&nbsp;</i><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">(خاصتها / ملكها)</i></font></p>\r\n</td>\r\n</tr>\r\n<tr class=\"tr dtr\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; height: 63px;\">\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 332px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">it&nbsp;</i><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">(هو أو هي لغير الإنسان)</i></font></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 364px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">its</i></font></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: 0px; border-right-color: #e5e4e9; height: 63px; width: 362px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">its*&nbsp;</i><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">(خاصتها/ خاصته / ملكها / ملكه)</i></font></p>\r\n</td>\r\n</tr>\r\n<tr class=\"tr dtr\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; height: 63px;\">\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 332px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">we&nbsp;</i><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">(نحن)</i></font></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 364px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">our</i></font><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\"><font color=\"#BFEDD2\"> &gt;&gt;&gt; This is our book. (هذا كتاب</font><font color=\"#E67E23\">نا</font><font color=\"#BFEDD2\">)</font></i></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: 0px; border-right-color: #e5e4e9; height: 63px; width: 362px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">ours&nbsp;</i><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">(خاصتنا/ ملكنا)</i></font></p>\r\n</td>\r\n</tr>\r\n<tr class=\"tr dtr\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; height: 63px;\">\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 332px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">they&nbsp;</i><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">(هم)</i></font></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: thin; border-right-color: #e5e4e9; height: 63px; width: 364px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">their</i></font><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\"><font color=\"#BFEDD2\"> &gt;&gt;&gt; This is <font color=\"#E67E23\">their </font>book. (هذا كتاب</font><font color=\"#E67E23\">هم</font><font color=\"#BFEDD2\">)</font></i></p>\r\n</td>\r\n<td class=\"td dtd\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; padding: 10px 5px 10px 15px; border-bottom-color: #e5e4e9; border-right-width: 0px; border-right-color: #e5e4e9; height: 63px; width: 362px;\">\r\n<p class=\"p dp\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; line-height: 1.4; margin: 10px 0px;\"><font color=\"#BFEDD2\"><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">theirs&nbsp;</i><i class=\"ti\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">(خاصتهم/ ملكهم)</i></font></p>\r\n</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<p>&nbsp;</p>', 'https://www.onlinemathlearning.com/image-files/possessive-pronouns-adjectives.png', '[\"0\"]', 3, 3, 0, 1, '[\"1\"]');
INSERT INTO `lessons` VALUES (36, 'الدرس الثاني - أدوات النكرة', 'ستجد في هذا الدرس كيف نستخدم صيغة النكرة في اللغة الإنجليزية', '<p align=\"center\">سيتم وضع محتوى الدرس قريبََا</p>', 'https://www.mindmeister.com/images/download/35803207', '[\"0\"]', 3, 3, 0, 2, '[\"2\"]');
INSERT INTO `lessons` VALUES (48, 'Present simple ', 'Grammer', '<p>The present simple is the base form of the verb :</p>\r\n<p>I work in London</p>\r\n<p>But with the personal singular(he /she/it)we add (s)</p>\r\n<p>She works in London</p>\r\n<p>..</p>\r\n<p>Look at these questions :</p>\r\n<p>Do you play the piano?</p>\r\n<p>Where do you live?</p>\r\n<p>Does Jack play football?</p>\r\n<p>Where does he come from?</p>\r\n<p>Do they live in Manchester?</p>\r\n<p>Where do they work?</p>\r\n<p>We use&nbsp; do/does to make questions with the present simple.</p>\r\n<p>We use(does) for the personal singular(he/she/it) or (do) for the others.</p>\r\n<p>..</p>\r\n<p>Look at these sentences :</p>\r\n<p>I don\'t like football</p>\r\n<p>They don\'t work at the weekend</p>\r\n<p>John doesn\'t live in Manchester</p>\r\n<p>We use doesn\'t to make negatives with personal singular(he/she/it),or don\'t with others.</p>\r\n<p>..</p>\r\n<p>We use present simple to talk about:</p>\r\n<p>1-Facts</p>\r\n<ul>\r\n<li>&nbsp;Light travels at almost 300,000 kilometers per second&nbsp;</li>\r\n<li>The human body contains 206 bones</li>\r\n<li>I am a student</li>\r\n<li>They live in London</li>\r\n</ul>\r\n<p>2-Something that happens regulary in the present:</p>\r\n<ul>\r\n<li>I play football every week</li>\r\n</ul>\r\n<p>&nbsp;</p>', 'content://com.android.chrome.FileProvider/images/screenshot/16030036239241923880563.jpg', '[\"0\"]', 8, 15, 1, 1, '[]');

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
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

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
INSERT INTO `roles` VALUES (1, 'Teacher', '[\"view_courses\",\"add_courses\",\"edit_courses\",\"delete_courses\",\"view_users\"]', 3);
INSERT INTO `roles` VALUES (2, 'SuperAdmin', '[\"view_categories\",\"add_categories\",\"edit_categories\",\"delete_categories\",\"view_courses\",\"add_courses\",\"edit_courses\",\"delete_courses\",\"view_users\",\"add_users\",\"edit_users\",\"suspend_users\",\"add_roles\",\"edit_roles\",\"view_roles\",\"delete_roles\",\"assign_roles\"]', 1);
INSERT INTO `roles` VALUES (3, 'Supervisor', '[\"view_courses\",\"view_users\",\"add_users\",\"edit_users\",\"suspend_users\",\"add_roles\",\"edit_roles\",\"view_roles\"]', 2);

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
INSERT INTO `users` VALUES (13, 'Asmaa', 'Beheery', '$2y$10$jja7Vu2TbQUlyChnbXHoFe5JnnzH1fKU7fRSh1x9m5KCXfywaWWDa', 'e.elghamed1@yahoo.com', 1, NULL, '', '1', 665, 0, 0, NULL, '2021-01-06 00:12:06');
INSERT INTO `users` VALUES (14, 'Ahmed', 'Fathi', '$2y$10$yhnN/h4UnCFt/3KrirXayef590mfU/q3IAJD/vRKaa.Glono8mIwa', 'e.elghamed@yahoo.com', 3, NULL, '/images/avatar.png', '2', 4410, 0, 1, NULL, '2021-01-06 00:12:12');
INSERT INTO `users` VALUES (15, 'Noura ', 'Halawa', '$2y$10$yhnN/h4UnCFt/3KrirXayef590mfU/q3IAJD/vRKaa.Glono8mIwa', 'nonokal400@gmail.com', 3, NULL, '/images/avatar.png', '1', 2070, 0, 1, NULL, '2021-01-06 12:23:16');
INSERT INTO `users` VALUES (16, 'Taha', 'Mohamed', '$2y$10$eHyOYMvlHV5vxG383VMbDud0nqhGUfAaaYphL8IqST5/Q2iSBM2Yq', 'taha.bushido1@gmail.com', 1, NULL, '/images/avatar.png', '1', 35, 1, 1, NULL, '2021-01-06 16:03:15');
INSERT INTO `users` VALUES (17, 'Omar', 'Fathi', '$2y$10$mq/F3nbjmrFUTCgDbq0ZH.lVGZw1cTWts9cwqhXwH61DpIJEtB2oK', 'omar@yahoo.com', 1, NULL, '/images/avatar.png', 'en', 0, 0, 0, '2021-01-05 13:10:13', '2021-01-06 00:12:15');

SET FOREIGN_KEY_CHECKS = 1;
