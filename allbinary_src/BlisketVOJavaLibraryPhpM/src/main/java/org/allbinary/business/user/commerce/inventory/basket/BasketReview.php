<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\basket;

class BasketReview extends \java\lang\Object_ {
    public $items = null;
    public static $jci_BasketReview = false;

    public static function jclinit() {
        if (self::$jci_BasketReview) {
            return;
        }
        self::$jci_BasketReview = true;
    }

    public function initFields_BasketReview() {
        $this->items = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_BasketReview_0() {
        $this->jinit_Object_0();
        $this->initFields_BasketReview();
        return $this;
    }
    public function isValid_0() {
        return true;
    }
    public function addItem_1($item) {
        $this->items->add_1($item);
    }
    public function getItems_0() {
        return $this->items;
    }
    public function removeItem_1($id) {
        $itemArray = $this->items->toArray_0();
        $size = \count($itemArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item = $itemArray[$index];
            if ((\JS::compareTo_1($item->getId_0(), $id) == 0)) {
                $this->items->remove_1($item);
            }
        }
    }
    public function adjustItem_2($id, $num) {
        $itemArray = $this->items->toArray_0();
        $size = \count($itemArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item = $itemArray[$index];
            if ((\JS::compareTo_1($item->getId_0(), $id) == 0)) {
                $item->setNumber_1($num);
            }
        }
    }
    public function getTotalWeight_0() {
        $weightFloat = 0.0;
        $itemArray = $this->items->toArray_0();
        $size = \count($itemArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item = $itemArray[$index];
            $weightFloat = \JR::f32($weightFloat + \JN::floatValue_0(\JR::box('Float', $item->getWeight_0())));
        }
        return \JN::toString_0(\JR::box('Float', $weightFloat));
    }
    public function getNumberOfItems_0() {
        return \JR::box('Integer', $this->items->size_0());
    }
    public function getIds_0() {
        $idSet = (new \java\util\HashSet())->jinit_HashSet_0();
        $itemArray = $this->items->toArray_0();
        $size = \count($itemArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item = $itemArray[$index];
            $idSet->add_1($item->getId_0());
        }
        return $idSet;
    }
    public function getNumberOf_1($id) {
        $itemArray = $this->items->toArray_0();
        $size = \count($itemArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item = $itemArray[$index];
            if ((\JS::compareTo_1($item->getId_0(), $id) == 0)) {
                return \JR::box('Integer', $item->getNumber_0());
            }
        }
        return \JR::box('Integer', 0);
    }
    public function toXmlNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\business\user\commerce\inventory\basket\BasketData::$BASKET);
        $itemArray = $this->items->toArray_0();
        $size = \count($itemArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item = $itemArray[$index];
            $node->appendChild_1((new \org\allbinary\business\user\commerce\inventory\item\ItemView())->jinit_ItemView_2($item, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0())->toXmlNode_1($document));
        }
        return $node;
    }
}

\org\allbinary\business\user\commerce\inventory\basket\BasketReview::jclinit();

