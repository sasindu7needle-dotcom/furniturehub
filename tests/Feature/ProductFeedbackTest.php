<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductQuestion;
use App\Models\ProductReview;
use Tests\TestCase;

class ProductFeedbackTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('The PDO SQLite driver is not installed.');
        }

        $this->artisan('migrate:fresh');
    }

    private function asAdmin(): static
    {
        return $this->withSession(['admin_authenticated' => true, 'admin_username' => 'admin']);
    }

    public function test_review_is_moderated_before_being_published(): void
    {
        $product = Product::firstOrFail();
        $body = 'A thoughtful and very comfortable piece of furniture.';

        $this->post(route('product.reviews.store', $product), [
            'feedback_type' => 'review',
            'name' => 'Review Customer',
            'email' => 'review@example.com',
            'rating' => 5,
            'title' => 'Beautiful craftsmanship',
            'body' => $body,
        ])->assertRedirect(route('product.show', $product).'#reviews')->assertSessionHas('feedback_status');

        $review = ProductReview::firstOrFail();
        $this->assertFalse($review->is_approved);
        $this->get(route('product.show', $product))->assertDontSee($body);

        $this->asAdmin()->patch(route('admin.feedback.reviews.approve', $review))->assertRedirect();
        $this->get(route('product.show', $product))->assertSee($body)->assertSee('5.0');
    }

    public function test_question_appears_after_admin_answers_it(): void
    {
        $product = Product::firstOrFail();
        $questionText = 'Can this chair be ordered in a darker timber finish?';
        $answer = 'Yes, our team can discuss custom timber finishes with you.';

        $this->post(route('product.questions.store', $product), [
            'feedback_type' => 'question',
            'name' => 'Question Customer',
            'email' => 'question@example.com',
            'question' => $questionText,
        ])->assertRedirect(route('product.show', $product).'#reviews');

        $question = ProductQuestion::firstOrFail();
        $this->get(route('product.show', $product))->assertDontSee($questionText);

        $this->asAdmin()->patch(route('admin.feedback.questions.answer', $question), ['answer' => $answer])->assertRedirect();
        $this->get(route('product.show', $product))->assertSee($questionText)->assertSee($answer);
    }

    public function test_feedback_admin_requires_authentication(): void
    {
        $this->get('/admin/feedback')->assertRedirect('/admin/login');
    }

    public function test_feedback_inputs_are_validated(): void
    {
        $product = Product::firstOrFail();

        $this->post(route('product.reviews.store', $product), [])->assertSessionHasErrors(['name', 'email', 'rating', 'body']);
        $this->post(route('product.questions.store', $product), [])->assertSessionHasErrors(['name', 'email', 'question']);
    }
}
