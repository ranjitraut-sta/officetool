<?php

namespace App\Core\Hooks;

use App\Core\Services\Lms\LessonCompletionService;
use App\Core\Services\Lms\NavigationButtonService;
use App\Modules\LMS\Services\Interfaces\CourseServiceInterface;

class LessonProgressionHook
{
    public static function isLessonCompleted($lessonId, $userId = null)
    {
        $service = app(LessonCompletionService::class);
        return $service->isCompleted($lessonId, $userId);
    }

    public static function getNavigationButtons($currentLessonId)
    {
        $service = app(NavigationButtonService::class);
        return $service->generate($currentLessonId);
    }

    public static function userHasCompleteCourse($courseId)
    {
        $service = app(LessonCompletionService::class);
        return $service->userHasCompleteCourse($courseId);
    }

    public static function getTotalLessonsInCourse($courseId)
    {
        $service = app(CourseServiceInterface::class);
        return $service->getTotalLessonsInCourse($courseId);
    }


    public static function userLessonProgress($courseId)
    {
        $service = app(LessonCompletionService::class);
        return $service->userLessonProgress($courseId);
    }
}
