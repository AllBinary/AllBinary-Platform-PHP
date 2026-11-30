<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class PreGameLockableFormPaintableFactory extends \org\allbinary\graphics\form\ItemPaintableFactory {
    public $lockedIndex = 0;
    public static $jci_PreGameLockableFormPaintableFactory = false;

    public static function jclinit() {
        if (self::$jci_PreGameLockableFormPaintableFactory) {
            return;
        }
        self::$jci_PreGameLockableFormPaintableFactory = true;
    }

    public function initFields_PreGameLockableFormPaintableFactory() {
        return $this;
    }
    public function jinit_PreGameLockableFormPaintableFactory_1($lockedIndex) {
        $this->jinit_ItemPaintableFactory_0();
        $this->initFields_PreGameLockableFormPaintableFactory();
        $this->lockedIndex = $lockedIndex;
        return $this;
    }
    public function getInstanceItemPaintable_1($paintableForm) {
        return (new \org\allbinary\game\displayable\canvas\PreGameLockablePaintable())->jinit_PreGameLockablePaintable_2($paintableForm, $this->lockedIndex);
    }
}

\org\allbinary\game\displayable\canvas\PreGameLockableFormPaintableFactory::jclinit();

