<?php

use App\Enums\ApplicationStatus;

test('the statuses are numbered in pipeline order', function () {
    expect(array_map(fn (ApplicationStatus $status) => $status->order(), ApplicationStatus::cases()))
        ->toBe([1, 2, 3, 4, 5]);
});

test('a move goes forward or to Rejected, never back and never out of Rejected', function (
    ApplicationStatus $from,
    ApplicationStatus $to,
    bool $allowed,
) {
    expect($from->canMoveTo($to))->toBe($allowed);
})->with([
    'wishlist to applied' => [ApplicationStatus::Wishlist, ApplicationStatus::Applied, true],
    'wishlist to interviewing (a skip forward)' => [ApplicationStatus::Wishlist, ApplicationStatus::Interviewing, true],
    'interviewing to offer' => [ApplicationStatus::Interviewing, ApplicationStatus::Offer, true],
    'applied back to wishlist' => [ApplicationStatus::Applied, ApplicationStatus::Wishlist, false],
    'offer back to interviewing' => [ApplicationStatus::Offer, ApplicationStatus::Interviewing, false],
    'wishlist to rejected' => [ApplicationStatus::Wishlist, ApplicationStatus::Rejected, true],
    'offer to rejected' => [ApplicationStatus::Offer, ApplicationStatus::Rejected, true],
    'rejected to applied' => [ApplicationStatus::Rejected, ApplicationStatus::Applied, false],
    'applied to applied (no move at all)' => [ApplicationStatus::Applied, ApplicationStatus::Applied, false],
    'rejected to rejected' => [ApplicationStatus::Rejected, ApplicationStatus::Rejected, false],
]);

test('allowedNext lists exactly the moves canMoveTo allows', function () {
    expect(ApplicationStatus::Wishlist->allowedNext())->toBe([
        ApplicationStatus::Applied, ApplicationStatus::Interviewing, ApplicationStatus::Offer, ApplicationStatus::Rejected,
    ])
        ->and(ApplicationStatus::Offer->allowedNext())->toBe([ApplicationStatus::Rejected])
        ->and(ApplicationStatus::Rejected->allowedNext())->toBe([]);
});
