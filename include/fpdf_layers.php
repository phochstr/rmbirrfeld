<?php
require_once 'fpdf.php';

class FPDF_Layers extends FPDF
{

    var $layers = array();

    var $current_layer = - 1;

    var $open_layer_pane = false;

    function AddLayer($name, $visible = true)
    {
        $this->layers[] = array(
            'name' => $name,
            'visible' => $visible
        );
        return count($this->layers) - 1;
    }

    function BeginLayer($id)
    {
        $this->EndLayer();
        $this->_out('/OC /OC' . $id . ' BDC');
        $this->current_layer = $id;
    }

    function EndLayer()
    {
        if ($this->current_layer >= 0) {
            $this->_out('EMC');
            $this->current_layer = - 1;
        }
    }

    function OpenLayerPane()
    {
        $this->open_layer_pane = true;
    }

    function _endpage()
    {
        $this->EndLayer();
        parent::_endpage();
    }

    function _enddoc()
    {
        if ($this->PDFVersion < '1.5')
            $this->PDFVersion = '1.5';
        parent::_enddoc();
    }

    function _putlayers()
    {
        foreach ($this->layers as $id => $layer) {
            $this->_newobj();
            $this->layers[$id]['n'] = $this->n;
            $this->_out('<</Type /OCG /Name ' . $this->_textstring($this->_UTF8toUTF16($layer['name'])) . '>>');
            $this->_out('endobj');
        }
    }

    function _putresources()
    {
        $this->_putlayers();
        parent::_putresources();
    }

    function _putresourcedict()
    {
        parent::_putresourcedict();
        $this->_out('/Properties <<');
        foreach ($this->layers as $id => $layer)
            $this->_out('/OC' . $id . ' ' . $layer['n'] . ' 0 R');
        $this->_out('>>');
    }

    function _putcatalog()
    {
        parent::_putcatalog();
        $l = '';
        $l_off = '';
        foreach ($this->layers as $layer) {
            $l .= $layer['n'] . ' 0 R ';
            if (! $layer['visible'])
                $l_off .= $layer['n'] . ' 0 R ';
        }
        $this->_out("/OCProperties <</OCGs [$l] /D <</OFF [$l_off] /Order [$l]>>>>");
        if ($this->open_layer_pane)
            $this->_out('/PageMode /UseOC');
    }
}
?>