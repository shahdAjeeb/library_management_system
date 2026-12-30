<?php

// Put it in: lang/en/messages.php

return [
    // General
    'not_found'              => 'The requested item was not found',

    // Users
    'otp_mail_failed'        => 'Could not send the code, please try again later',
    'register_success'       => 'Account created successfully. Please enter the verification code sent to your email',
    'otp_invalid'            => 'The verification code is invalid or expired',
    'account_verified'       => 'Account verified successfully, you can now log in',
    'invalid_credentials'    => 'Invalid phone number or password',
    'verify_account_first'   => 'Please verify your account first',
    'login_success'          => 'Login successful',
    'logout_success'         => 'Logged out successfully',
    'forgot_sent'            => 'If the email is registered, a verification code has been sent',
    'password_reset_success' => 'Password changed successfully',

    // Books
    'category_not_found'     => 'Category not found',
    'book_not_found'         => 'Book not found',
    'book_added'             => 'Book added successfully',
    'book_updated'           => 'Book updated successfully',
    'book_deleted'           => 'Book deleted successfully',
    'book_in_orders'         => 'Cannot delete a book that is part of orders',
    'book_delete_failed'     => 'Cannot delete the book because it is linked to other data',
    'qty_below_reserved'     => 'Quantity cannot be lower than the reserved amount (:reserved)',

    // Categories
    'category_added'         => 'Category added successfully',
    'category_updated'       => 'Category updated successfully',
    'category_deleted'       => 'Category deleted successfully',
    'category_has_books'     => 'Cannot delete a category that contains books',
    'category_delete_failed' => 'Cannot delete the category because it is linked to other data',

    // Orders
    'card_expired'           => 'The card has expired',
    'qty_unavailable'        => "The requested quantity of ':name' is not available (available: :available)",
    'order_created'          => 'Order created successfully',
    'invalid_transition'     => 'Transition not allowed, only the next status is permitted',
    'status_updated'         => 'Status updated successfully',
    'payment_updated'        => 'Payment status updated successfully',
    'order_not_received'     => 'Cannot return a book from an order that has not been received yet',
    'book_not_in_order'      => 'The book is not part of this order',
    'book_already_returned'  => 'This book has already been returned',
    'book_returned'          => 'Book return recorded and quantity updated successfully',
];
