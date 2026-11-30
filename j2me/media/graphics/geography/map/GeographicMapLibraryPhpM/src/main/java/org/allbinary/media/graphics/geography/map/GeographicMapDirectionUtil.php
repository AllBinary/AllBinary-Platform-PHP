<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class GeographicMapDirectionUtil extends \java\lang\Object_ {
    public $MESSAGE = null;
    public $ERROR = null;
    public $EQUAL = null;
    public static $jci_GeographicMapDirectionUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GeographicMapDirectionUtil) {
            return;
        }
        self::$jci_GeographicMapDirectionUtil = true;
        self::$instance = (new \org\allbinary\media\graphics\geography\map\GeographicMapDirectionUtil())->jinit_GeographicMapDirectionUtil_0();
    }

    public function initFields_GeographicMapDirectionUtil() {
        $this->MESSAGE = 'Cell Position should have been cached!!!';
        $this->ERROR = 'Error: ';
        $this->EQUAL = ' == ';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GeographicMapDirectionUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_GeographicMapDirectionUtil();
        return $this;
    }
    public function getDirectionFromCellPositionToAdjacentCellPosition_2($fromGeographicMapCellPosition, $toGeographicMapCellPosition) {
        $fromColumn = $fromGeographicMapCellPosition->getColumn_0();
        $fromRow = $fromGeographicMapCellPosition->getRow_0();
        $goColumn = $toGeographicMapCellPosition->getColumn_0();
        $goRow = $toGeographicMapCellPosition->getRow_0();
        $directionFactory = \org\allbinary\direction\DirectionFactory::getInstance_0();
        if ((\JR::i32($fromColumn - 1) == $goColumn)) {
            return $directionFactory->LEFT;
        } else if ((\JR::i32($fromColumn + 1) == $goColumn)) {
            return $directionFactory->RIGHT;
        } else if ((\JR::i32($fromRow - 1) == $goRow)) {
            return $directionFactory->UP;
        } else if ((\JR::i32($fromRow + 1) == $goRow)) {
            return $directionFactory->DOWN;
        } else if (($fromGeographicMapCellPosition === $toGeographicMapCellPosition)) {
            return $directionFactory->NO_DIRECTION;
        } else if ((($fromRow == $goRow) && ($fromColumn == $goColumn))) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->MESSAGE));
        }
        return $directionFactory->NOT_BORDERED_WITH;
    }
    public function getEightDirectionFromCellPositionToAdjacentCellPosition_2($fromGeographicMapCellPosition, $toGeographicMapCellPosition) {
        $fromColumn = $fromGeographicMapCellPosition->getColumn_0();
        $fromRow = $fromGeographicMapCellPosition->getRow_0();
        $goColumn = $toGeographicMapCellPosition->getColumn_0();
        $goRow = $toGeographicMapCellPosition->getRow_0();
        $directionFactory = \org\allbinary\direction\DirectionFactory::getInstance_0();
        if (($fromRow == $goRow)) {
            if ((\JR::i32($fromColumn - 1) == $goColumn)) {
                return $directionFactory->LEFT;
            } else if ((\JR::i32($fromColumn + 1) == $goColumn)) {
                return $directionFactory->RIGHT;
            }
        } else if ((\JR::i32($fromRow - 1) == $goRow)) {
            if (($fromColumn == $goColumn)) {
                return $directionFactory->UP;
            }
            if ((\JR::i32($fromColumn - 1) == $goColumn)) {
                return $directionFactory->UP_LEFT;
            } else if ((\JR::i32($fromColumn + 1) == $goColumn)) {
                return $directionFactory->UP_RIGHT;
            }
        } else if ((\JR::i32($fromRow + 1) == $goRow)) {
            if (($fromColumn == $goColumn)) {
                return $directionFactory->DOWN;
            }
            if ((\JR::i32($fromColumn - 1) == $goColumn)) {
                return $directionFactory->DOWN_LEFT;
            } else if ((\JR::i32($fromColumn + 1) == $goColumn)) {
                return $directionFactory->DOWN_RIGHT;
            }
        } else if (($fromGeographicMapCellPosition === $toGeographicMapCellPosition)) {
            return $directionFactory->NO_DIRECTION;
        } else if ((($fromRow == $goRow) && ($fromColumn == $goColumn))) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->MESSAGE));
        }
        return $directionFactory->NOT_BORDERED_WITH;
    }
    public function getDirectionFromCellPositionToCellPosition_2($fromGeographicMapCellPosition, $toGeographicMapCellPosition) {
        $fromColumn = $fromGeographicMapCellPosition->getColumn_0();
        $fromRow = $fromGeographicMapCellPosition->getRow_0();
        $goColumn = $toGeographicMapCellPosition->getColumn_0();
        $goRow = $toGeographicMapCellPosition->getRow_0();
        $directionFactory = \org\allbinary\direction\DirectionFactory::getInstance_0();
        if (($fromColumn > $goColumn)) {
            return $directionFactory->LEFT;
        } else if (($fromColumn < $goColumn)) {
            return $directionFactory->RIGHT;
        } else if (($fromRow > $goRow)) {
            return $directionFactory->UP;
        } else if (($fromRow < $goRow)) {
            return $directionFactory->DOWN;
        }
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $string = $stringMaker->append_1(\org\allbinary\graphics\CellPosition::toStringCellPosition_1($fromGeographicMapCellPosition))->append_1(' == ')->append_1(\org\allbinary\graphics\CellPosition::toStringCellPosition_1($toGeographicMapCellPosition))->toString_0();
        $stringMaker->delete_2(0, $stringMaker->length_0());
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($stringMaker->append_1('Error: ')->append_1($string)->toString_0()));
    }
    public function getEightDirectionFromCellPositionToCellPosition_2($fromGeographicMapCellPosition, $toGeographicMapCellPosition) {
        $fromColumn = $fromGeographicMapCellPosition->getColumn_0();
        $fromRow = $fromGeographicMapCellPosition->getRow_0();
        $goColumn = $toGeographicMapCellPosition->getColumn_0();
        $goRow = $toGeographicMapCellPosition->getRow_0();
        $directionFactory = \org\allbinary\direction\DirectionFactory::getInstance_0();
        if (($fromGeographicMapCellPosition === $toGeographicMapCellPosition)) {
            return $directionFactory->NO_DIRECTION;
        } else if (($fromRow == $goRow)) {
            if (($fromColumn > $goColumn)) {
                return $directionFactory->LEFT;
            } else if (($fromColumn < $goColumn)) {
                return $directionFactory->RIGHT;
            }
        } else if (($fromRow > $goRow)) {
            if (($fromColumn > $goColumn)) {
                return $directionFactory->UP_LEFT;
            } else if (($fromColumn < $goColumn)) {
                return $directionFactory->UP_RIGHT;
            } else if (($fromColumn == $goColumn)) {
                return $directionFactory->UP;
            }
        } else if (($fromRow < $goRow)) {
            if (($fromColumn > $goColumn)) {
                return $directionFactory->DOWN_LEFT;
            } else if (($fromColumn < $goColumn)) {
                return $directionFactory->DOWN_RIGHT;
            } else if (($fromColumn == $goColumn)) {
                return $directionFactory->DOWN;
            }
        }
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->ERROR);
        $stringBuffer->append_1(\org\allbinary\graphics\CellPosition::toStringCellPosition_1($fromGeographicMapCellPosition));
        $stringBuffer->append_1($this->EQUAL);
        $stringBuffer->append_1(\org\allbinary\graphics\CellPosition::toStringCellPosition_1($toGeographicMapCellPosition));
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($stringBuffer->toString_0()));
    }
}

\org\allbinary\media\graphics\geography\map\GeographicMapDirectionUtil::jclinit();

