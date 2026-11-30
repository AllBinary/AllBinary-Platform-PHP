<?php
// Generated Code Do Not Modify

class AppTest extends \java\lang\Object_ {
    public static $jci_AppTest = false;

    public static function jclinit() {
        if (self::$jci_AppTest) {
            return;
        }
        self::$jci_AppTest = true;
    }

    public function initFields_AppTest() {
        return $this;
    }

    public function jinit_AppTest_0() {
        $this->jinit_Object_0();
        $this->initFields_AppTest();
        return $this;
    }
    public function testAddition_0() {
        \org\junit\jupiter\api\Assertions::assertEquals_2(2, \JR::i32(1 + 1));
    }
    public function testStringEquality_0() {
        $expected = 'Hello World!';
        $actual = 'Hello World!';
        \org\junit\jupiter\api\Assertions::assertEquals_2($expected, $actual);
    }
    public function testBooleanAssertions_0() {
        \org\junit\jupiter\api\Assertions::assertTrue_1(true);
        \org\junit\jupiter\api\Assertions::assertFalse_1(false);
    }
}

\AppTest::jclinit();

