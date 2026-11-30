<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer;

class LayerInterfaceFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $list = null;
    public $HASHTABLE_LABEL = null;
    public static $jci_LayerInterfaceFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_LayerInterfaceFactory) {
            return;
        }
        self::$jci_LayerInterfaceFactory = true;
        self::$SINGLETON = (new \org\allbinary\layer\LayerInterfaceFactory())->jinit_LayerInterfaceFactory_0();
    }

    public function initFields_LayerInterfaceFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->list = \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
        $this->HASHTABLE_LABEL = 'Hashtable: ';
        return $this;
    }

    public function jinit_LayerInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LayerInterfaceFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function init_0() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
    }
    public function getNexInstance_4($hashtable, $x, $y, $z) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->HASHTABLE_LABEL)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($hashtable))->toString_0(), $this, $commonStrings->GET_INSTANCE);
        $typeInteger = $hashtable->get_1(\org\allbinary\layer\Layer::$ID);
        $layerInterfaceFactoryInterface = $this->list->objectArray[\JR::i32(\JN::intValue_0($typeInteger) - 1)];
        return $layerInterfaceFactoryInterface->getNextInstance_4($hashtable, $x, $y, $z);
    }
    public function add_1($layerInterfaceFactoryInterface) {
        $this->list->add_1($layerInterfaceFactoryInterface);
    }
}

\org\allbinary\layer\LayerInterfaceFactory::jclinit();

