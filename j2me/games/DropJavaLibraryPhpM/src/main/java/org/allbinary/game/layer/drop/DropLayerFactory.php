<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\drop;

class DropLayerFactory extends \java\lang\Object_ {
    public $list = null;
    public $basicArrayListUtil = null;
    public static $jci_DropLayerFactory = false;
    public static $DROP_LAYER_FACTORY = null;

    public static function jclinit() {
        if (self::$jci_DropLayerFactory) {
            return;
        }
        self::$jci_DropLayerFactory = true;
        self::$DROP_LAYER_FACTORY = (new \org\allbinary\game\layer\drop\DropLayerFactory())->jinit_DropLayerFactory_0();
    }

    public function initFields_DropLayerFactory() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->basicArrayListUtil = \org\allbinary\util\BasicArrayListUtil::getInstance_0();
        return $this;
    }
    public function jinit_DropLayerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_DropLayerFactory();
        return $this;
    }
    public function clear_0() {
        $this->list->clear_0();
    }
    public static function getInstance_0() {
        return self::$DROP_LAYER_FACTORY;
    }
    public function getSize_0() {
        return $this->list->size_0();
    }
    public function getRandomInstance_0() {
        return $this->basicArrayListUtil->getRandom_1($this->list);
    }
    public function add_1($layerInterfaceFactoryInterface) {
        $this->list->add_1($layerInterfaceFactoryInterface);
    }
    public function getList_0() {
        return $this->list;
    }
}

\org\allbinary\game\layer\drop\DropLayerFactory::jclinit();

