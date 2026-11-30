<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class LockableFormPaintableFactory extends \org\allbinary\graphics\form\ItemPaintableFactory {
    public $lockedIndex = 0;
    public static $jci_LockableFormPaintableFactory = false;

    public static function jclinit() {
        if (self::$jci_LockableFormPaintableFactory) {
            return;
        }
        self::$jci_LockableFormPaintableFactory = true;
    }

    public function initFields_LockableFormPaintableFactory() {
        return $this;
    }
    public function jinit_LockableFormPaintableFactory_1($lockedIndex) {
        $this->jinit_ItemPaintableFactory_0();
        $this->initFields_LockableFormPaintableFactory();
        $this->lockedIndex = $lockedIndex;
        return $this;
    }
    public function getInstanceItemPaintable_1($paintableForm) {
        return (new \org\allbinary\graphics\form\LockablePaintable())->jinit_LockablePaintable_1($this->lockedIndex);
    }
}

\org\allbinary\graphics\form\LockableFormPaintableFactory::jclinit();

