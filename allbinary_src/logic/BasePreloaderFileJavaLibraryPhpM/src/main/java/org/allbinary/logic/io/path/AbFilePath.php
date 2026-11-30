<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\path;

class AbFilePath extends \org\allbinary\logic\io\path\AbPath {
    public static $jci_AbFilePath = false;

    public static function jclinit() {
        if (self::$jci_AbFilePath) {
            return;
        }
        self::$jci_AbFilePath = true;
    }

    public function initFields_AbFilePath() {
        return $this;
    }
    public function jinit_AbFilePath_1($aPath) {
        $this->jinit_AbPath_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->initFields_AbFilePath();
        $pathData = \org\allbinary\logic\io\path\AbPathData::getInstance_0();
        $abPathUtil = \org\allbinary\logic\io\path\PathUtil::getInstance_0();
        $this->schema = $this->getSchema_1($aPath);
        $this->setName_1($pathData->getNameFromPath_1($aPath));
        $this->setPath_1($abPathUtil->adjust_1($this->getPathFromPath_1(\JV::toString_0($abPathUtil->removeNameFromPath_1($aPath)))));
        return $this;
    }
}

\org\allbinary\logic\io\path\AbFilePath::jclinit();

