<?php
require __DIR__ . '/vendor/autoload.php';

use Google\Protobuf\Internal\Message;
use Google\Protobuf\Internal\GPBUtil;

// Define a simple message type for testing
class TestMessage extends Message
{
    private $testField = '';

    public function getTestField()
    {
        return $this->testField;
    }

    public function setTestField($value)
    {
        GPBUtil::checkString($value, true);
        $this->testField = $value;
    }
}

// Create a new TestMessage and set a value
$message = new TestMessage();
$message->setTestField('Hello, Protobuf!');

// Serialize the message to a binary string
$serialized = $message->serializeToString();

// Deserialize the binary string back to a message
$newMessage = new TestMessage();
$newMessage->mergeFromString($serialized);

// Display the message field
echo 'TestField: ' . $newMessage->getTestField();
?>
