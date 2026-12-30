<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CourseReviewController;
use App\Http\Controllers\Admin\CycleController as AdminCycleController;
use App\Http\Controllers\Admin\CycleLectureController as AdminCycleLectureController;
use App\Http\Controllers\Admin\CycleMaterialController as AdminCycleMaterialController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EnrollmentController as AdminEnrollmentController;
use App\Http\Controllers\Admin\InstructorApplicationController as AdminInstructorApplicationController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\LearningPathController as AdminLearningPathController;
use App\Http\Controllers\Admin\MaterialController as AdminMaterialController;
use App\Http\Controllers\Admin\MaterialHtmlController as AdminMaterialHtmlController;
use App\Http\Controllers\Admin\MaterialPageController as AdminMaterialPageController;
use App\Http\Controllers\Admin\MaterialThumbnailController as AdminMaterialThumbnailController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Admin\QuizQuestionController as AdminQuizQuestionController;
use App\Http\Controllers\Admin\ReelController as AdminReelController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\SubscriptionPlanController as AdminSubscriptionPlanController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CycleController;
use App\Http\Controllers\CycleLectureController;
use App\Http\Controllers\CycleMaterialController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Instructor\CourseController as InstructorCourseController;
use App\Http\Controllers\Instructor\CourseSectionController;
use App\Http\Controllers\Instructor\DashboardController as InstructorDashboardController;
use App\Http\Controllers\Instructor\LessonController;
use App\Http\Controllers\InstructorApplicationController;
use App\Http\Controllers\LearningPathController;
use App\Http\Controllers\LessonProgressController;
use App\Http\Controllers\LessonViewController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MaterialHtmlController;
use App\Http\Controllers\MaterialPageController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\ReelController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\SubscriptionSelectionController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/terms', fn () => Inertia::render('Legal/Terms'))->name('terms');
Route::get('/privacy', fn () => Inertia::render('Legal/Privacy'))->name('privacy');

// Everything else needs a session — visitors are sent to log in first,
// and a logged-in user lands on their own dashboard instead of here.
Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');
    Route::get('/lessons/{lesson}', [LessonViewController::class, 'show'])->name('lessons.show');
    Route::get('/material-pages/{materialPage}', [MaterialPageController::class, 'show'])->name('material-pages.show');
    Route::get('/cycle-lectures/{cycleLecture}', [CycleLectureController::class, 'show'])->name('cycle-lectures.show');
    Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');
    Route::get('/learning-paths', [LearningPathController::class, 'index'])->name('learning-paths.index');
    Route::get('/learning-paths/{learningPath:slug}', [LearningPathController::class, 'show'])->name('learning-paths.show');

    Route::get('/materials', [MaterialController::class, 'index'])->name('materials.index');
    Route::get('/materials/{material:slug}', [MaterialController::class, 'show'])->name('materials.show');
    Route::get('/materials/{material}/html-content/{path?}', [MaterialHtmlController::class, 'show'])
        ->where('path', '.*')
        ->name('materials.html-content');

    Route::get('/cycles', [CycleController::class, 'index'])->name('cycles.index');
    Route::get('/cycles/{cycle:slug}', [CycleController::class, 'show'])->name('cycles.show');

    Route::get('/reels', [ReelController::class, 'index'])->name('reels.index');

    Route::get('/become-instructor', [InstructorApplicationController::class, 'create'])->name('instructor-application.create');
    Route::post('/become-instructor', [InstructorApplicationController::class, 'store'])->name('instructor-application.store');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');

    Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'store'])->name('courses.enroll');
    Route::post('/lessons/{lesson}/complete', [LessonProgressController::class, 'store'])->name('lessons.complete');

    Route::post('/checkout/{plan}', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/{payment}/success', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/{payment}/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');

    Route::get('/subscriptions/{subscription}/select', [SubscriptionSelectionController::class, 'edit'])->name('subscriptions.select.edit');
    Route::post('/subscriptions/{subscription}/select', [SubscriptionSelectionController::class, 'update'])->name('subscriptions.select.update');

    Route::get('/cycle-materials/{cycleMaterial}/view', [CycleMaterialController::class, 'show'])->name('cycle-materials.view');

    Route::get('/quizzes/{quiz}/take', [QuizAttemptController::class, 'create'])->name('quizzes.take');
    Route::post('/quizzes/{quiz}/attempts', [QuizAttemptController::class, 'store'])->name('quiz-attempts.store');
    Route::get('/quiz-attempts/{quizAttempt}', [QuizAttemptController::class, 'show'])->name('quiz-attempts.show');

    Route::post('/purchases/materials/{material}', [PurchaseController::class, 'storeMaterial'])->name('purchases.materials.store');
    Route::post('/purchases/cycles/{cycle}', [PurchaseController::class, 'storeCycle'])->name('purchases.cycles.store');
    Route::get('/purchases/{payment}/success', [PurchaseController::class, 'success'])->name('purchases.success');
    Route::get('/purchases/{payment}/cancel', [PurchaseController::class, 'cancel'])->name('purchases.cancel');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::middleware('role:admin')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/instructors', [InstructorController::class, 'index'])->name('instructors.index');
        Route::get('/instructors/create', [InstructorController::class, 'create'])->name('instructors.create');
        Route::post('/instructors', [InstructorController::class, 'store'])->name('instructors.store');
        Route::post('/instructors/{instructor}/toggle-active', [InstructorController::class, 'toggleActive'])->name('instructors.toggle-active');

        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::put('/staff/{staff}/permissions', [StaffController::class, 'updatePermissions'])->name('staff.permissions');
        Route::post('/staff/{staff}/toggle-active', [StaffController::class, 'toggleActive'])->name('staff.toggle-active');

        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/learning-paths', [AdminLearningPathController::class, 'index'])->name('learning-paths.index');
        Route::get('/learning-paths/{learningPath}', [AdminLearningPathController::class, 'show'])->name('learning-paths.show');
        Route::post('/learning-paths', [AdminLearningPathController::class, 'store'])->name('learning-paths.store');
        Route::put('/learning-paths/{learningPath}', [AdminLearningPathController::class, 'update'])->name('learning-paths.update');
        Route::delete('/learning-paths/{learningPath}', [AdminLearningPathController::class, 'destroy'])->name('learning-paths.destroy');

        Route::get('/materials', [AdminMaterialController::class, 'index'])->name('materials.index');
        Route::get('/materials/create', [AdminMaterialController::class, 'create'])->name('materials.create');
        Route::post('/materials', [AdminMaterialController::class, 'store'])->name('materials.store');
        Route::get('/materials/{material}/edit', [AdminMaterialController::class, 'edit'])->name('materials.edit');
        Route::put('/materials/{material}', [AdminMaterialController::class, 'update'])->name('materials.update');
        Route::delete('/materials/{material}', [AdminMaterialController::class, 'destroy'])->name('materials.destroy');

        Route::post('/materials/{material}/html', [AdminMaterialHtmlController::class, 'store'])->name('materials.html.store');
        Route::delete('/materials/{material}/html', [AdminMaterialHtmlController::class, 'destroy'])->name('materials.html.destroy');

        Route::post('/materials/{material}/thumbnail', [AdminMaterialThumbnailController::class, 'store'])->name('materials.thumbnail.store');
        Route::delete('/materials/{material}/thumbnail', [AdminMaterialThumbnailController::class, 'destroy'])->name('materials.thumbnail.destroy');

        Route::post('/materials/{material}/pages', [AdminMaterialPageController::class, 'store'])->name('material-pages.store');
        Route::put('/material-pages/{materialPage}', [AdminMaterialPageController::class, 'update'])->name('material-pages.update');
        Route::delete('/material-pages/{materialPage}', [AdminMaterialPageController::class, 'destroy'])->name('material-pages.destroy');

        Route::get('/material-pages/{materialPage}/quiz', [AdminQuizController::class, 'edit'])->name('material-pages.quiz.edit');
        Route::post('/material-pages/{materialPage}/quiz', [AdminQuizController::class, 'store'])->name('material-pages.quiz.store');
        Route::put('/quizzes/{quiz}', [AdminQuizController::class, 'update'])->name('quizzes.update');
        Route::delete('/quizzes/{quiz}', [AdminQuizController::class, 'destroy'])->name('quizzes.destroy');

        Route::post('/quizzes/{quiz}/questions', [AdminQuizQuestionController::class, 'store'])->name('quiz-questions.store');
        Route::delete('/quiz-questions/{quizQuestion}', [AdminQuizQuestionController::class, 'destroy'])->name('quiz-questions.destroy');

        Route::get('/cycles', [AdminCycleController::class, 'index'])->name('cycles.index');
        Route::get('/cycles/create', [AdminCycleController::class, 'create'])->name('cycles.create');
        Route::post('/cycles', [AdminCycleController::class, 'store'])->name('cycles.store');
        Route::get('/cycles/{cycle}/edit', [AdminCycleController::class, 'edit'])->name('cycles.edit');
        Route::put('/cycles/{cycle}', [AdminCycleController::class, 'update'])->name('cycles.update');
        Route::delete('/cycles/{cycle}', [AdminCycleController::class, 'destroy'])->name('cycles.destroy');

        Route::post('/cycles/{cycle}/lectures', [AdminCycleLectureController::class, 'store'])->name('cycle-lectures.store');
        Route::put('/cycle-lectures/{cycleLecture}', [AdminCycleLectureController::class, 'update'])->name('cycle-lectures.update');
        Route::delete('/cycle-lectures/{cycleLecture}', [AdminCycleLectureController::class, 'destroy'])->name('cycle-lectures.destroy');

        Route::post('/cycles/{cycle}/materials', [AdminCycleMaterialController::class, 'store'])->name('cycle-materials.store');
        Route::delete('/cycle-materials/{cycleMaterial}', [AdminCycleMaterialController::class, 'destroy'])->name('cycle-materials.destroy');

        Route::get('/reels', [AdminReelController::class, 'index'])->name('reels.index');
        Route::post('/reels', [AdminReelController::class, 'store'])->name('reels.store');
        Route::put('/reels/{reel}', [AdminReelController::class, 'update'])->name('reels.update');
        Route::delete('/reels/{reel}', [AdminReelController::class, 'destroy'])->name('reels.destroy');

        Route::get('/instructor-applications', [AdminInstructorApplicationController::class, 'index'])->name('instructor-applications.index');
        Route::post('/instructor-applications/{instructorApplication}/approve', [AdminInstructorApplicationController::class, 'approve'])->name('instructor-applications.approve');
        Route::post('/instructor-applications/{instructorApplication}/reject', [AdminInstructorApplicationController::class, 'reject'])->name('instructor-applications.reject');
    });

    // Content moderation — admin (via its synced permissions) or any
    // moderator explicitly granted the 'review_courses' permission.
    Route::middleware('permission:review_courses')->group(function () {
        Route::get('/courses', [CourseReviewController::class, 'index'])->name('courses.index');
        Route::get('/courses/{course}', [CourseReviewController::class, 'show'])->name('courses.show');
        Route::post('/courses/{course}/approve', [CourseReviewController::class, 'approve'])->name('courses.approve');
        Route::post('/courses/{course}/reject', [CourseReviewController::class, 'reject'])->name('courses.reject');
        Route::post('/courses/{course}/unpublish', [CourseReviewController::class, 'unpublish'])->name('courses.unpublish');
        Route::post('/courses/{course}/learning-path', [CourseReviewController::class, 'assignLearningPath'])->name('courses.assign-learning-path');
        Route::delete('/courses/{course}', [CourseReviewController::class, 'destroy'])->name('courses.destroy');
    });

    Route::middleware('permission:manage_subscriptions')->group(function () {
        Route::get('/subscription-plans', [AdminSubscriptionPlanController::class, 'index'])->name('subscription-plans.index');
        Route::post('/subscription-plans', [AdminSubscriptionPlanController::class, 'store'])->name('subscription-plans.store');
        Route::put('/subscription-plans/{subscriptionPlan}', [AdminSubscriptionPlanController::class, 'update'])->name('subscription-plans.update');
        Route::delete('/subscription-plans/{subscriptionPlan}', [AdminSubscriptionPlanController::class, 'destroy'])->name('subscription-plans.destroy');

        Route::get('/enrollments', [AdminEnrollmentController::class, 'index'])->name('enrollments.index');
        Route::post('/enrollments', [AdminEnrollmentController::class, 'store'])->name('enrollments.store');
        Route::delete('/enrollments/{enrollment}', [AdminEnrollmentController::class, 'destroy'])->name('enrollments.destroy');
        Route::delete('/content-accesses/{contentAccess}', [AdminEnrollmentController::class, 'destroyContentAccess'])->name('content-accesses.destroy');
    });
});

Route::middleware(['auth', 'verified', 'role:instructor'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::get('/', [InstructorDashboardController::class, 'index'])->name('dashboard');

    Route::get('/courses', [InstructorCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', [InstructorCourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [InstructorCourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [InstructorCourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [InstructorCourseController::class, 'update'])->name('courses.update');
    Route::post('/courses/{course}/submit', [InstructorCourseController::class, 'submit'])->name('courses.submit');

    Route::post('/courses/{course}/sections', [CourseSectionController::class, 'store'])->name('sections.store');
    Route::put('/sections/{section}', [CourseSectionController::class, 'update'])->name('sections.update');
    Route::delete('/sections/{section}', [CourseSectionController::class, 'destroy'])->name('sections.destroy');

    Route::post('/sections/{section}/lessons', [LessonController::class, 'store'])->name('lessons.store');
    Route::put('/lessons/{lesson}', [LessonController::class, 'update'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])->name('lessons.destroy');
});

Route::middleware(['auth', 'verified', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/', [StudentDashboardController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';
