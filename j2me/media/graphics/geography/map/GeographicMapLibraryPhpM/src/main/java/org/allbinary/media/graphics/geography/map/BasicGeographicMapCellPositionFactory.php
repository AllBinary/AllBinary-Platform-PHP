<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class BasicGeographicMapCellPositionFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $geographicMapCellPositionArray = null;
    public $geographicMapInterface = null;
    public $geographicMapCellPositionFactoryInterface = null;
    public $columns = 0;
    public $rows = 0;
    public $tiledLayer = null;
    public static $jci_BasicGeographicMapCellPositionFactory = false;

    public static function jclinit() {
        if (self::$jci_BasicGeographicMapCellPositionFactory) {
            return;
        }
        self::$jci_BasicGeographicMapCellPositionFactory = true;
    }

    public function initFields_BasicGeographicMapCellPositionFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicGeographicMapCellPositionFactory_1($geographicMapInterface) {
        $this->jinit_Object_0();
        $this->initFields_BasicGeographicMapCellPositionFactory();
        $this->geographicMapInterface = $geographicMapInterface;
        $this->geographicMapCellPositionFactoryInterface = $this->geographicMapInterface->getGeographicMapCellPositionFactoryInterface_0();
        $this->tiledLayer = $this->geographicMapInterface->getAllBinaryTiledLayer_0();
        $this->columns = $this->tiledLayer->getColumns_0();
        $this->rows = $this->tiledLayer->getRows_0();
        $this->geographicMapCellPositionArray = \JR::newArray2($this->rows, $this->columns, null);
        $this->init_0();
        return $this;
    }
    public function init_0() {
        $tiledLayer = $this->tiledLayer;
        $columns = $this->getColumns_0();
        $rows = $this->getRows_0();
        $width = $tiledLayer->getCellWidth_0();
        $height = $tiledLayer->getCellHeight_0();
        $column = 0;
        for (; ($column < $columns); $column = \JR::i32($column + 1)) {
            $row = 0;
            for (; ($row < $rows); $row = \JR::i32($row + 1)) {
                $this->createInstance_4($column, $row, $width, $height);
            }
        }
    }
    public function visit_1($geographicMapCelPositionFactoryInitVisitorInterface) {
        $tiledLayer = $this->tiledLayer;
        $columns = $this->getColumns_0();
        $rows = $this->getRows_0();
        try {
            $cellPosition = null;
            $column = 0;
            for (; ($column < $columns); $column = \JR::i32($column + 1)) {
                $row = 0;
                for (; ($row < $rows); $row = \JR::i32($row + 1)) {
                    $cellPosition = $this->getAt_2($column, $row);
                    $geographicMapCelPositionFactoryInitVisitorInterface->visit_2($tiledLayer, $cellPosition);
                }
            }
        } catch (\Throwable $jxN70938) {
            $jcN70938 = \JR::caught($jxN70938);
            if (($jcN70938 instanceof \java\lang\Exception)) {
                $e = $jcN70938;
            $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
            $this->logUtil->put_4((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($commonSeps->BRACKET_OPEN)->appendint_1($rows)->append_1($commonSeps->BRACKET_CLOSE)->append_1($commonSeps->BRACKET_OPEN)->appendint_1($columns)->append_1($commonSeps->BRACKET_CLOSE)->toString_0(), $this, 'visit', $e);
            throw \JR::t($e);
            } else {
                throw $jxN70938;
            }
        }
    }
    public function getAt_2($i_column, $i_row) {
        return $this->geographicMapCellPositionArray[$i_row][$i_column];
    }
    public function getInstance_1($anotherMapGeographicMapCellPosition) {
        return $this->getAt_2($anotherMapGeographicMapCellPosition->getColumn_0(), $anotherMapGeographicMapCellPosition->getRow_0());
    }
    public function createInstance_4($i_column, $i_row, $width, $height) {
        $cellPositionCanBeNull = $this->geographicMapCellPositionArray[$i_row][$i_column];
        if (($cellPositionCanBeNull === null)) {
            $cellPositionCanBeNull = $this->geographicMapCellPositionFactoryInterface->getInstance_7($this->geographicMapInterface, $i_column, $i_row, $this->columns, $this->rows, $width, $height);
            $this->geographicMapCellPositionArray[$i_row][$i_column] = $cellPositionCanBeNull;
        }
        return $cellPositionCanBeNull;
    }
    public function getColumns_0() {
        return $this->columns;
    }
    public function getRows_0() {
        return $this->rows;
    }
}

\org\allbinary\media\graphics\geography\map\BasicGeographicMapCellPositionFactory::jclinit();

