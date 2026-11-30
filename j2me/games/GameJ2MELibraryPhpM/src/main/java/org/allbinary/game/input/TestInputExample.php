<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class TestInputExample extends \java\lang\Object_ implements \org\allbinary\game\input\TestInputInterface {
    public $testValue = 0;
    public static $jci_TestInputExample = false;

    public static function jclinit() {
        if (self::$jci_TestInputExample) {
            return;
        }
        self::$jci_TestInputExample = true;
    }

    public function initFields_TestInputExample() {
        return $this;
    }

    public function jinit_TestInputExample_0() {
        $this->jinit_Object_0();
        $this->initFields_TestInputExample();
        return $this;
    }
    public function up_0() {
    }
    public function down_0() {
    }
    public function left_0() {
        $this->testValue = \JR::i32($this->testValue + 1);
    }
    public function right_0() {
        $this->testValue = \JR::i32($this->testValue - 1);
    }
    public function strafeLeft_0() {
    }
    public function strafeRight_0() {
    }
    public function paint_1($graphics) {
    }
    public function paintThreed_1($graphics) {
    }
}

\org\allbinary\game\input\TestInputExample::jclinit();

