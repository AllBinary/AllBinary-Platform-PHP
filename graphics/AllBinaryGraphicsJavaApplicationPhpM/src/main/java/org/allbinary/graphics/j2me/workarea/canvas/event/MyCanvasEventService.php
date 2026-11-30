<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\canvas\event;

class MyCanvasEventService extends \java\lang\Object_ {
    public static $jci_MyCanvasEventService = false;
    public static $listenerList = null;
    public static $DELETE = 'delete';
    public static $DUPLICATE = 'duplicate';
    public static $SELECT = 'select';
    public static $ROTATE = 'rotate';
    public static $EXPLODE = 'explode';
    public static $AUTOEXPLODE = 'autoExplode';
    public static $CENTER = 'center';

    public static function jclinit() {
        if (self::$jci_MyCanvasEventService) {
            return;
        }
        self::$jci_MyCanvasEventService = true;
        self::$listenerList = (new \javax\swing\event\EventListenerList())->jinit_EventListenerList_0();
    }

    public function initFields_MyCanvasEventService() {
        return $this;
    }
    public function jinit_MyCanvasEventService_0() {
        $this->jinit_Object_0();
        $this->initFields_MyCanvasEventService();
        return $this;
    }
    public static function addListener_1($listener) {
        self::$listenerList->add_2((\JR::getClass($listener)), $listener);
    }
    public static function removeListener_1($listener) {
        self::$listenerList->remove_2((\JR::getClass($listener)), $listener);
    }
    public static function fire_1($evt) {
        $listeners = self::$listenerList->getListenerList_0();
        $i = 0;
        for (; ($i < \count($listeners)); $i = \JR::i32($i + 2)) {
            if ((\JR::same($listeners[$i], \JR::getClass($listeners[\JR::i32($i + 1)])))) {
                if ((\JS::compareTo_1($evt->getCommand_0(), self::$DELETE) == 0)) {
                    ($listeners[\JR::i32($i + 1)])->delete_1($evt);
                } else if ((\JS::compareTo_1($evt->getCommand_0(), self::$DUPLICATE) == 0)) {
                    ($listeners[\JR::i32($i + 1)])->duplicate_1($evt);
                } else if ((\JS::compareTo_1($evt->getCommand_0(), self::$SELECT) == 0)) {
                    ($listeners[\JR::i32($i + 1)])->select_1($evt);
                } else if ((\JS::compareTo_1($evt->getCommand_0(), self::$ROTATE) == 0)) {
                    ($listeners[\JR::i32($i + 1)])->rotate_1($evt);
                } else if ((\JS::compareTo_1($evt->getCommand_0(), self::$EXPLODE) == 0)) {
                    ($listeners[\JR::i32($i + 1)])->explode_1($evt);
                } else if ((\JS::compareTo_1($evt->getCommand_0(), self::$AUTOEXPLODE) == 0)) {
                    ($listeners[\JR::i32($i + 1)])->autoExplode_1($evt);
                } else if ((\JS::compareTo_1($evt->getCommand_0(), self::$CENTER) == 0)) {
                    ($listeners[\JR::i32($i + 1)])->center_1($evt);
                }
            }
        }
    }
}

\org\allbinary\graphics\j2me\workarea\canvas\event\MyCanvasEventService::jclinit();

