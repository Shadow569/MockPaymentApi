<?php
require_once __DIR__ . "/../../vendor/autoload.php";

set_error_handler("\\App\\Base\\Exception\\BaseHandler::handleError");
set_exception_handler("App\\Base\\Exception\\BaseHandler::handleException");