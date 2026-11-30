<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\geological\resources;

class GeologicalResourceInfoHudPaintable extends \org\allbinary\game\layer\waypoint\WaypointInfoHudPaintable {
    public $keyvalueDrawString = null;
    public $fontHeight = 0;
    public static $jci_GeologicalResourceInfoHudPaintable = false;
    public static $RESOURCES = 'Resources: ';

    public static function jclinit() {
        if (self::$jci_GeologicalResourceInfoHudPaintable) {
            return;
        }
        self::$jci_GeologicalResourceInfoHudPaintable = true;
    }

    public function initFields_GeologicalResourceInfoHudPaintable() {
        $this->fontHeight = 0;
        return $this;
    }
    public function jinit_GeologicalResourceInfoHudPaintable_0() {
        $this->jinit_WaypointInfoHudPaintable_0();
        $this->initFields_GeologicalResourceInfoHudPaintable();
        $this->keyvalueDrawString = (new \org\allbinary\graphics\draw\KeyValueDrawCharArray())->jinit_KeyValueDrawCharArray_2(self::$RESOURCES, $this->textX);
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        parent::updateMeasurement_1($graphics);
        $font = $graphics->getFont_0();
        $this->fontHeight = (\JR::i32(2 * $font->getHeight_0()));
    }
    public function updateSelectionInfo_0() {
        parent::updateSelectionInfo_0();
        $rtsLayer = $this->rtsLayerP;
        $list = $rtsLayer->geographicMapCellPositionAreaBase->getOccupyingGeographicMapCellPositionList_0();
        $total = 0;
        $index = $list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $geographicMapCellPosition = $list->get_1($index);
            $total = \JR::i32($total + $geographicMapCellPosition->getGeologicalResource_0()->getTotal_0());
        }
        $this->keyvalueDrawString->update_2($this->getPrimitiveLongUtil_0()->getCharArray_1($total), $this->getPrimitiveLongUtil_0()->getCurrentTotalDigits_0());
    }
    public function paint_1($graphics) {
        parent::paint_1($graphics);
        $this->keyvalueDrawString->paint_2($graphics, (\JR::arith('PLUS', $this->y, $this->fontHeight)));
    }
}

\org\allbinary\game\layer\geological\resources\GeologicalResourceInfoHudPaintable::jclinit();

