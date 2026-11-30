<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class CellPositionFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $NONE = null;
    public $cellPositionArray = null;
    public $columns = 0;
    public $rows = 0;
    public static $jci_CellPositionFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_CellPositionFactory) {
            return;
        }
        self::$jci_CellPositionFactory = true;
        self::$SINGLETON = (new \org\allbinary\graphics\CellPositionFactory())->jinit_CellPositionFactory_0();
    }

    public function initFields_CellPositionFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->NONE = (new \org\allbinary\graphics\CellPosition())->jinit_CellPosition_4(-1, -1, -1, -1);
        $this->cellPositionArray = \JR::newArray2(0, 0, null);
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_CellPositionFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CellPositionFactory();
        return $this;
    }
    public function init_2($columns, $rows) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Init: columns: ');
        $stringBuffer->appendint_1($columns);
        $stringBuffer->append_1(' rows: ');
        $stringBuffer->appendint_1($rows);
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $commonStrings->INIT);
        $this->cellPositionArray = \JR::newArray2($columns, $rows, null);
        $this->columns = $columns;
        $this->rows = $rows;
        $column = 0;
        for (; ($column < $columns); $column = \JR::i32($column + 1)) {
            $row = 0;
            for (; ($row < $rows); $row = \JR::i32($row + 1)) {
                $this->createInstance_2($column, $row);
            }
        }
    }
    public function getInstanceColRow_2($i_column, $i_row) {
        try {
            return $this->cellPositionArray[$i_column][$i_row];
        } catch (\Throwable $jxN68401) {
            $jcN68401 = \JR::caught($jxN68401);
            if (($jcN68401 instanceof \java\lang\Exception)) {
                $e = $jcN68401;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('columns: ')->appendint_1($this->getColumns_0())->append_1(' rows: ')->appendint_1($this->getRows_0())->append_1(' col: ')->appendint_1($i_column)->append_1(' row: ')->appendint_1($i_row)->toString_0(), $this, $commonStrings->GET_INSTANCE, $e);
            return $this->NONE;
            } else {
                throw $jxN68401;
            }
        }
    }
    public function createInstance_2($i_column, $i_row) {
        $cellPositionCanBeNull = $this->cellPositionArray[$i_column][$i_row];
        if (($cellPositionCanBeNull === null)) {
            $cellPositionCanBeNull = (new \org\allbinary\graphics\CellPosition())->jinit_CellPosition_4($i_column, $i_row, $this->columns, $this->rows);
            $this->cellPositionArray[$i_column][$i_row] = $cellPositionCanBeNull;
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

\org\allbinary\graphics\CellPositionFactory::jclinit();

