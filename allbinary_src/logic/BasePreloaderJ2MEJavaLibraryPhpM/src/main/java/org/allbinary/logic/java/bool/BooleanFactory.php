<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\bool;

class BooleanFactory extends \java\lang\Object_ {
    public $TRUE = null;
    public $FALSE = null;
    public $TRUE_STRING = null;
    public $FALSE_STRING = null;
    public $YES = null;
    public $NO = null;
    public static $jci_BooleanFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BooleanFactory) {
            return;
        }
        self::$jci_BooleanFactory = true;
        self::$instance = (new \org\allbinary\logic\java\bool\BooleanFactory())->jinit_BooleanFactory_0();
    }

    public function initFields_BooleanFactory() {
        $this->TRUE = \JR::box('Boolean', true);
        $this->FALSE = \JR::box('Boolean', false);
        $this->TRUE_STRING = \JN::toString_0($this->TRUE);
        $this->FALSE_STRING = \JN::toString_0($this->FALSE);
        $this->YES = 'yes';
        $this->NO = 'no';
        return $this;
    }

    public function jinit_BooleanFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BooleanFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function toStringb_1($bool) {
        if ($bool) {
            return $this->TRUE_STRING;
        } else {
            return $this->FALSE_STRING;
        }
    }
}

\org\allbinary\logic\java\bool\BooleanFactory::jclinit();

