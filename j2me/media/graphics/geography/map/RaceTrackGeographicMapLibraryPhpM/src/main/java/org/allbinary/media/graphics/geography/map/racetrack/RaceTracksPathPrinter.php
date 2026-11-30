<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class RaceTracksPathPrinter extends \java\lang\Object_ {
    public static $jci_RaceTracksPathPrinter = false;

    public static function jclinit() {
        if (self::$jci_RaceTracksPathPrinter) {
            return;
        }
        self::$jci_RaceTracksPathPrinter = true;
    }

    public function initFields_RaceTracksPathPrinter() {
        return $this;
    }

    public function jinit_RaceTracksPathPrinter_0() {
        $this->jinit_Object_0();
        $this->initFields_RaceTracksPathPrinter();
        return $this;
    }
    public function printPath_1($list) {
        $size = $list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $anyType = $list->get_1($index);
            \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('pathList.add(cellPositionFactory.getInstance')->append_1(\JV::toString_0($anyType))->append_1(');')->toString_0(), $this, 'printPath');
        }
    }
    public function printPaths_1($list) {
        $size = $list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            \java\lang\System::$out->println_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(' Path ')->appendint_1($index)->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->COLON_SEP)->toString_0());
            $this->printPath_1($list->get_1($index));
        }
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\RaceTracksPathPrinter::jclinit();

