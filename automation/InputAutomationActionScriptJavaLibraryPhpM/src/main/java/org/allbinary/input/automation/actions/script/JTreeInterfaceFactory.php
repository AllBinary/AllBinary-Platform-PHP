<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script;

class JTreeInterfaceFactory extends \java\lang\Object_ {
    public $jTreeInterface = null;
    public static $jci_JTreeInterfaceFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_JTreeInterfaceFactory) {
            return;
        }
        self::$jci_JTreeInterfaceFactory = true;
        self::$instance = (new \org\allbinary\input\automation\actions\script\JTreeInterfaceFactory())->jinit_JTreeInterfaceFactory_0();
    }

    public function initFields_JTreeInterfaceFactory() {
        return $this;
    }

    public function jinit_JTreeInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_JTreeInterfaceFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function set_1($jTreeInterface) {
        $this->jTreeInterface = $jTreeInterface;
    }
    public function getJTreeInterface_0() {
        return $this->jTreeInterface;
    }
}

\org\allbinary\input\automation\actions\script\JTreeInterfaceFactory::jclinit();

