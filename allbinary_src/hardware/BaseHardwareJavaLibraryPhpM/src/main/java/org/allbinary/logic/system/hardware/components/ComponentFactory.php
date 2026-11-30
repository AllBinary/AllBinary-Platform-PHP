<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components;

class ComponentFactory extends \java\lang\Object_ {
    public $VGA = null;
    public $IDE = null;
    public $SCSI = null;
    public $BRIDGE = null;
    public $ETHERNET = null;
    public $USB = null;
    public $MULTIMEDIA = null;
    public $PCI = null;
    public $RAID = null;
    public $SMBUS = null;
    public $PIC = null;
    public $Class = null;
    public $UNKNOWN = null;
    public static $jci_ComponentFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ComponentFactory) {
            return;
        }
        self::$jci_ComponentFactory = true;
        self::$instance = (new \org\allbinary\logic\system\hardware\components\ComponentFactory())->jinit_ComponentFactory_0();
    }

    public function initFields_ComponentFactory() {
        $this->VGA = (new \org\allbinary\logic\system\hardware\components\Component())->jinit_Component_1('VGA');
        $this->IDE = (new \org\allbinary\logic\system\hardware\components\Component())->jinit_Component_1('IDE');
        $this->SCSI = (new \org\allbinary\logic\system\hardware\components\Component())->jinit_Component_1('SCSI');
        $this->BRIDGE = (new \org\allbinary\logic\system\hardware\components\Component())->jinit_Component_1('bridge');
        $this->ETHERNET = (new \org\allbinary\logic\system\hardware\components\Component())->jinit_Component_1('Ethernet');
        $this->USB = (new \org\allbinary\logic\system\hardware\components\Component())->jinit_Component_1('USB');
        $this->MULTIMEDIA = (new \org\allbinary\logic\system\hardware\components\Component())->jinit_Component_1('Multimedia');
        $this->PCI = (new \org\allbinary\logic\system\hardware\components\Component())->jinit_Component_1('PCI');
        $this->RAID = (new \org\allbinary\logic\system\hardware\components\Component())->jinit_Component_1('RAID');
        $this->SMBUS = (new \org\allbinary\logic\system\hardware\components\Component())->jinit_Component_1('SMBus');
        $this->PIC = (new \org\allbinary\logic\system\hardware\components\Component())->jinit_Component_1('PIC');
        $this->Class = (new \org\allbinary\logic\system\hardware\components\Component())->jinit_Component_1('Class');
        $this->UNKNOWN = (new \org\allbinary\logic\system\hardware\components\Component())->jinit_Component_1(\org\allbinary\string\CommonStrings::getInstance_0()->UNKNOWN);
        return $this;
    }

    public function jinit_ComponentFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ComponentFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\system\hardware\components\ComponentFactory::jclinit();

