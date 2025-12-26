<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        /**
         * ======================
         * COURSES
         * ======================
         */
        $course1 = Course::updateOrCreate(
            ['slug' => 'english-for-beginners'],
            [
                'title' => 'English for Beginners',
                'description' => 'Learn basic English vocabulary, grammar, and conversation skills for beginners.',
                'level' => 'beginner',
                'price' => 0,
                'is_published' => true,
                'duration_hours' => 20,
            ]
        );

        $course2 = Course::updateOrCreate(
            ['slug' => 'intermediate-english-grammar'],
            [
                'title' => 'Intermediate English Grammar',
                'description' => 'Master intermediate English grammar concepts and improve your writing skills.',
                'level' => 'intermediate',
                'price' => 150000,
                'is_published' => true,
                'duration_hours' => 30,
            ]
        );

        $course3 = Course::updateOrCreate(
            ['slug' => 'advanced-business-english'],
            [
                'title' => 'Advanced Business English',
                'description' => 'Professional English for business communication, presentations, and negotiations.',
                'level' => 'advanced',
                'price' => 300000,
                'is_published' => true,
                'duration_hours' => 40,
            ]
        );

        /**
         * ======================
         * MODULES – COURSE 1
         * ======================
         */
        $module1_1 = Module::firstOrCreate(
            ['course_id' => $course1->id, 'title' => 'Basic Vocabulary'],
            ['description' => 'Learn essential English words and phrases', 'order' => 1]
        );

        $module1_2 = Module::firstOrCreate(
            ['course_id' => $course1->id, 'title' => 'Simple Grammar'],
            ['description' => 'Introduction to basic English grammar', 'order' => 2]
        );

        /**
         * ======================
         * LESSONS – MODULE 1
         * ======================
         */
        $lesson1 = Lesson::firstOrCreate(
            ['module_id' => $module1_1->id, 'title' => 'Greetings and Introductions'],
            [
                'description' => 'Learn how to greet people and introduce yourself',
                'type' => 'video',
                'content_url' => 'https://example.com/video1',
                'duration_minutes' => 15,
                'order' => 1,
                'is_free' => true,
            ]
        );

        Lesson::firstOrCreate(
            ['module_id' => $module1_1->id, 'title' => 'Numbers and Colors'],
            [
                'description' => 'Learn numbers 1-100 and basic colors',
                'type' => 'reading',
                'content_text' => 'Numbers and colors are fundamental vocabulary in English...',
                'duration_minutes' => 20,
                'order' => 2,
                'is_free' => true,
            ]
        );

        /**
         * ======================
         * QUIZ
         * ======================
         */
        $quiz = Quiz::firstOrCreate(
            ['lesson_id' => $lesson1->id, 'title' => 'Greetings Quiz'],
            [
                'description' => 'Test your knowledge of greetings and introductions',
                'passing_score' => 70,
                'time_limit_minutes' => 10,
            ]
        );

        $question = QuizQuestion::firstOrCreate(
            ['quiz_id' => $quiz->id, 'question' => 'What is the most common way to greet someone in English?'],
            [
                'type' => 'multiple_choice',
                'points' => 1,
                'order' => 1,
            ]
        );

        QuizAnswer::firstOrCreate(
            ['quiz_question_id' => $question->id, 'answer_text' => 'Hello'],
            ['is_correct' => true]
        );

        QuizAnswer::firstOrCreate(
            ['quiz_question_id' => $question->id, 'answer_text' => 'Goodbye'],
            ['is_correct' => false]
        );

        QuizAnswer::firstOrCreate(
            ['quiz_question_id' => $question->id, 'answer_text' => 'Thank you'],
            ['is_correct' => false]
        );

        QuizAnswer::firstOrCreate(
            ['quiz_question_id' => $question->id, 'answer_text' => 'Please'],
            ['is_correct' => false]
        );
    }
}
