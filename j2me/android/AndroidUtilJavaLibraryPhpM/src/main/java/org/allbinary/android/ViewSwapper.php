<?php
// Generated Code Do Not Modify
namespace org\allbinary\android;

class ViewSwapper extends \java\lang\Object_ {
    public $rootViewId = 0;
    public $activity = null;
    public $currentMainViewId = 0;
    public $mainViewArray = null;
    public $topViewArray = null;
    public static $jci_ViewSwapper = false;
    public static $NULL_VIEW_ARRAY = null;

    public static function jclinit() {
        if (self::$jci_ViewSwapper) {
            return;
        }
        self::$jci_ViewSwapper = true;
        self::$NULL_VIEW_ARRAY = \JR::newArray(0, null);
    }

    public function initFields_ViewSwapper() {
        $this->currentMainViewId = -1;
        $this->mainViewArray = self::$NULL_VIEW_ARRAY;
        $this->topViewArray = self::$NULL_VIEW_ARRAY;
        return $this;
    }
    public function jinit_ViewSwapper_2($activity, $rootViewId) {
        $this->jinit_Object_0();
        $this->initFields_ViewSwapper();
        $this->activity = $activity;
        $this->rootViewId = $rootViewId;
        return $this;
    }
    public function setMainViews_1($viewArray) {
        $this->mainViewArray = $viewArray;
    }
    public function setTopViewArray_1($topViewArray) {
        $this->topViewArray = $topViewArray;
    }
    public function setMainView_1($id) {
        $viewGroup = $this->activity->findViewById_1($this->rootViewId);
        if (($id != $this->currentMainViewId)) {
            $index = 0;
            for (; ($index < \count($this->topViewArray)); $index = \JR::i32($index + 1)) {
                $viewGroup->removeView_1($this->topViewArray[$index]);
            }
            $index = 0;
            for (; ($index < \count($this->mainViewArray)); $index = \JR::i32($index + 1)) {
                if (($id != $this->mainViewArray[$index]->getId_0())) {
                    $viewGroup->removeView_1($this->mainViewArray[$index]);
                }
            }
            $index = 0;
            for (; ($index < \count($this->mainViewArray)); $index = \JR::i32($index + 1)) {
                if (($id == $this->mainViewArray[$index]->getId_0())) {
                    $viewGroup->addView_1($this->mainViewArray[$index]);
                    $this->currentMainViewId = $id;
                }
            }
            $index = 0;
            for (; ($index < \count($this->topViewArray)); $index = \JR::i32($index + 1)) {
                $viewGroup->addView_1($this->topViewArray[$index]);
            }
        }
    }
}

\org\allbinary\android\ViewSwapper::jclinit();

