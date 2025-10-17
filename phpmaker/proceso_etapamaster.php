<?php

// Call Row_Rendering event
$proceso_etapa->Row_Rendering();

// pet_cod
$proceso_etapa->pet_cod->CellCssStyle = ""; $proceso_etapa->pet_cod->CellCssClass = "";
$proceso_etapa->pet_cod->CellAttrs = array(); $proceso_etapa->pet_cod->ViewAttrs = array(); $proceso_etapa->pet_cod->EditAttrs = array();

// pet_prt_cod
$proceso_etapa->pet_prt_cod->CellCssStyle = ""; $proceso_etapa->pet_prt_cod->CellCssClass = "";
$proceso_etapa->pet_prt_cod->CellAttrs = array(); $proceso_etapa->pet_prt_cod->ViewAttrs = array(); $proceso_etapa->pet_prt_cod->EditAttrs = array();

// pet_nom
$proceso_etapa->pet_nom->CellCssStyle = ""; $proceso_etapa->pet_nom->CellCssClass = "";
$proceso_etapa->pet_nom->CellAttrs = array(); $proceso_etapa->pet_nom->ViewAttrs = array(); $proceso_etapa->pet_nom->EditAttrs = array();

// pet_ndd
$proceso_etapa->pet_ndd->CellCssStyle = ""; $proceso_etapa->pet_ndd->CellCssClass = "";
$proceso_etapa->pet_ndd->CellAttrs = array(); $proceso_etapa->pet_ndd->ViewAttrs = array(); $proceso_etapa->pet_ndd->EditAttrs = array();

// Call Row_Rendered event
$proceso_etapa->Row_Rendered();
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("MasterRecord") ?><?php echo $proceso_etapa->TableCaption() ?><br>
<a href="<?php echo $gsMasterReturnUrl ?>"><?php echo $Language->Phrase("BackToMasterPage") ?></a></span></p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
	<thead>
		<tr>
			<td class="ewTableHeader"><?php echo $proceso_etapa->pet_cod->FldCaption() ?></td>
			<td class="ewTableHeader"><?php echo $proceso_etapa->pet_prt_cod->FldCaption() ?></td>
			<td class="ewTableHeader"><?php echo $proceso_etapa->pet_nom->FldCaption() ?></td>
			<td class="ewTableHeader"><?php echo $proceso_etapa->pet_ndd->FldCaption() ?></td>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td<?php echo $proceso_etapa->pet_cod->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_cod->ViewAttributes() ?>><?php echo $proceso_etapa->pet_cod->ListViewValue() ?></div></td>
			<td<?php echo $proceso_etapa->pet_prt_cod->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_prt_cod->ViewAttributes() ?>><?php echo $proceso_etapa->pet_prt_cod->ListViewValue() ?></div></td>
			<td<?php echo $proceso_etapa->pet_nom->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_nom->ViewAttributes() ?>><?php echo $proceso_etapa->pet_nom->ListViewValue() ?></div></td>
			<td<?php echo $proceso_etapa->pet_ndd->CellAttributes() ?>>
<div<?php echo $proceso_etapa->pet_ndd->ViewAttributes() ?>><?php echo $proceso_etapa->pet_ndd->ListViewValue() ?></div></td>
		</tr>
	</tbody>
</table>
</div>
</td></tr></table>
<br>
