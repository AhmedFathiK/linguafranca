-- Run once on the live database when deploying the public/ layout. Back up first.
-- Removes the leading /public from stored file paths and column defaults. Safe to re-run.
START TRANSACTION;
UPDATE `lessons` SET `image` = SUBSTRING(`image`, 8), `updated_at` = `updated_at` WHERE `image` LIKE '/public/%';
UPDATE `vocabs` SET `image` = SUBSTRING(`image`, 8), `updated_at` = `updated_at` WHERE `image` LIKE '/public/%';
UPDATE `vocabs` SET `audio` = SUBSTRING(`audio`, 8), `updated_at` = `updated_at` WHERE `audio` LIKE '/public/%';
UPDATE `vocabs` SET `example_audio` = SUBSTRING(`example_audio`, 8), `updated_at` = `updated_at` WHERE `example_audio` LIKE '/public/%';
UPDATE `users` SET `avatar` = SUBSTRING(`avatar`, 8), `updated_at` = `updated_at` WHERE `avatar` LIKE '/public/%';
UPDATE `questions` SET `audio` = SUBSTRING(`audio`, 8), `updated_at` = `updated_at` WHERE `audio` LIKE '/public/%';
UPDATE `students_certificates` SET `image` = SUBSTRING(`image`, 8), `updated_at` = `updated_at` WHERE `image` LIKE '/public/%';
UPDATE `files` SET `file_path` = SUBSTRING(`file_path`, 8), `updated_at` = `updated_at` WHERE `file_path` LIKE '/public/%';
UPDATE `courses` SET `image` = SUBSTRING(`image`, 8), `updated_at` = `updated_at` WHERE `image` LIKE '/public/%';
UPDATE `quizzes` SET `image` = SUBSTRING(`image`, 8), `updated_at` = `updated_at` WHERE `image` LIKE '/public/%';
COMMIT;
ALTER TABLE `lessons` ALTER COLUMN `image` SET DEFAULT '/dist/img/no-image-circle.png';
ALTER TABLE `courses` ALTER COLUMN `image` SET DEFAULT '/dist/img/no-image-circle.png';
ALTER TABLE `quizzes` ALTER COLUMN `image` SET DEFAULT '/dist/img/no-image-circle.png';
ALTER TABLE `users` ALTER COLUMN `avatar` SET DEFAULT '/assets/img/faces/82.png';
