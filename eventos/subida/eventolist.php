<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "eventoinfo.php" ?>
<?php include "userfn7.php" ?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php

// Create page object
$evento_list = new cevento_list();
$Page =& $evento_list;

// Page init
$evento_list->Page_Init();

// Page main
$evento_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($evento->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var evento_list = new ew_Page("evento_list");

// page properties
evento_list.PageID = "list"; // page ID
evento_list.FormID = "feventolist"; // form ID
var EW_PAGE_ID = evento_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
evento_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
evento_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
evento_list.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script type="text/javascript">
<!--
var ew_DHTMLEditors = [];

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<?php } ?>
<?php if ($evento->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$evento_list->lTotalRecs = $evento->SelectRecordCount();
	} else {
		if ($rs = $evento_list->LoadRecordset())
			$evento_list->lTotalRecs = $rs->RecordCount();
	}
	$evento_list->lStartRec = 1;
	if ($evento_list->lDisplayRecs <= 0 || ($evento->Export <> "" && $evento->ExportAll)) // Display all records
		$evento_list->lDisplayRecs = $evento_list->lTotalRecs;
	if (!($evento->Export <> "" && $evento->ExportAll))
		$evento_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $evento_list->LoadRecordset($evento_list->lStartRec-1, $evento_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $evento->TableCaption() ?>
</span></p>
<?php if ($evento->Export == "" && $evento->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(evento_list);" style="text-decoration: none;"><img id="evento_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="evento_list_SearchPanel">
<form name="feventolistsrch" id="feventolistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="evento">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($evento->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $evento_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
			<a href="eventosrch.php"><?php echo $Language->Phrase("AdvancedSearch") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($evento->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($evento->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($evento->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$evento_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="feventolist" id="feventolist" class="ewForm" action="" method="post">
<div id="gmp_evento" class="ewGridMiddlePanel">
<?php if ($evento_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $evento->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$evento_list->RenderListOptions();

// Render list options (header, left)
$evento_list->ListOptions->Render("header", "left");
?>
<?php if ($evento->eve_nom->Visible) { // eve_nom ?>
	<?php if ($evento->SortUrl($evento->eve_nom) == "") { ?>
		<td><?php echo $evento->eve_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_nom->FldCaption() ?></td><td style="width: 10px;"><?php if ($evento->eve_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_lo1->Visible) { // eve_lo1 ?>
	<?php if ($evento->SortUrl($evento->eve_lo1) == "") { ?>
		<td><?php echo $evento->eve_lo1->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_lo1) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_lo1->FldCaption() ?></td><td style="width: 10px;"><?php if ($evento->eve_lo1->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_lo1->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_tx1->Visible) { // eve_tx1 ?>
	<?php if ($evento->SortUrl($evento->eve_tx1) == "") { ?>
		<td><?php echo $evento->eve_tx1->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_tx1) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_tx1->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($evento->eve_tx1->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_tx1->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_tit->Visible) { // eve_tit ?>
	<?php if ($evento->SortUrl($evento->eve_tit) == "") { ?>
		<td><?php echo $evento->eve_tit->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_tit) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_tit->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($evento->eve_tit->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_tit->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_tx2->Visible) { // eve_tx2 ?>
	<?php if ($evento->SortUrl($evento->eve_tx2) == "") { ?>
		<td style="width: 200px;"><?php echo $evento->eve_tx2->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_tx2) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn" style="width: 200px;"><thead><tr><td><?php echo $evento->eve_tx2->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($evento->eve_tx2->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_tx2->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_ftx->Visible) { // eve_ftx ?>
	<?php if ($evento->SortUrl($evento->eve_ftx) == "") { ?>
		<td><?php echo $evento->eve_ftx->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_ftx) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_ftx->FldCaption() ?></td><td style="width: 10px;"><?php if ($evento->eve_ftx->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_ftx->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_fi1_a->Visible) { // eve_fi1_a ?>
	<?php if ($evento->SortUrl($evento->eve_fi1_a) == "") { ?>
		<td><?php echo $evento->eve_fi1_a->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_fi1_a) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_fi1_a->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($evento->eve_fi1_a->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_fi1_a->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_fi1_b->Visible) { // eve_fi1_b ?>
	<?php if ($evento->SortUrl($evento->eve_fi1_b) == "") { ?>
		<td><?php echo $evento->eve_fi1_b->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_fi1_b) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_fi1_b->FldCaption() ?></td><td style="width: 10px;"><?php if ($evento->eve_fi1_b->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_fi1_b->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_fi1_c->Visible) { // eve_fi1_c ?>
	<?php if ($evento->SortUrl($evento->eve_fi1_c) == "") { ?>
		<td><?php echo $evento->eve_fi1_c->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_fi1_c) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_fi1_c->FldCaption() ?></td><td style="width: 10px;"><?php if ($evento->eve_fi1_c->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_fi1_c->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_fi2_a->Visible) { // eve_fi2_a ?>
	<?php if ($evento->SortUrl($evento->eve_fi2_a) == "") { ?>
		<td><?php echo $evento->eve_fi2_a->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_fi2_a) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_fi2_a->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($evento->eve_fi2_a->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_fi2_a->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_fi2_b->Visible) { // eve_fi2_b ?>
	<?php if ($evento->SortUrl($evento->eve_fi2_b) == "") { ?>
		<td><?php echo $evento->eve_fi2_b->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_fi2_b) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_fi2_b->FldCaption() ?></td><td style="width: 10px;"><?php if ($evento->eve_fi2_b->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_fi2_b->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_fi2_c->Visible) { // eve_fi2_c ?>
	<?php if ($evento->SortUrl($evento->eve_fi2_c) == "") { ?>
		<td><?php echo $evento->eve_fi2_c->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_fi2_c) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_fi2_c->FldCaption() ?></td><td style="width: 10px;"><?php if ($evento->eve_fi2_c->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_fi2_c->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_fi3_a->Visible) { // eve_fi3_a ?>
	<?php if ($evento->SortUrl($evento->eve_fi3_a) == "") { ?>
		<td><?php echo $evento->eve_fi3_a->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_fi3_a) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_fi3_a->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($evento->eve_fi3_a->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_fi3_a->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_fi3_b->Visible) { // eve_fi3_b ?>
	<?php if ($evento->SortUrl($evento->eve_fi3_b) == "") { ?>
		<td><?php echo $evento->eve_fi3_b->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_fi3_b) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_fi3_b->FldCaption() ?></td><td style="width: 10px;"><?php if ($evento->eve_fi3_b->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_fi3_b->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_fi3_c->Visible) { // eve_fi3_c ?>
	<?php if ($evento->SortUrl($evento->eve_fi3_c) == "") { ?>
		<td><?php echo $evento->eve_fi3_c->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_fi3_c) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_fi3_c->FldCaption() ?></td><td style="width: 10px;"><?php if ($evento->eve_fi3_c->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_fi3_c->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_fi1->Visible) { // eve_fi1 ?>
	<?php if ($evento->SortUrl($evento->eve_fi1) == "") { ?>
		<td><?php echo $evento->eve_fi1->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_fi1) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_fi1->FldCaption() ?></td><td style="width: 10px;"><?php if ($evento->eve_fi1->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_fi1->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_fi2->Visible) { // eve_fi2 ?>
	<?php if ($evento->SortUrl($evento->eve_fi2) == "") { ?>
		<td><?php echo $evento->eve_fi2->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_fi2) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_fi2->FldCaption() ?></td><td style="width: 10px;"><?php if ($evento->eve_fi2->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_fi2->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($evento->eve_fi3->Visible) { // eve_fi3 ?>
	<?php if ($evento->SortUrl($evento->eve_fi3) == "") { ?>
		<td><?php echo $evento->eve_fi3->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $evento->SortUrl($evento->eve_fi3) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $evento->eve_fi3->FldCaption() ?></td><td style="width: 10px;"><?php if ($evento->eve_fi3->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($evento->eve_fi3->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$evento_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($evento->ExportAll && $evento->Export <> "") {
	$evento_list->lStopRec = $evento_list->lTotalRecs;
} else {
	$evento_list->lStopRec = $evento_list->lStartRec + $evento_list->lDisplayRecs - 1; // Set the last record to display
}
$evento_list->lRecCount = $evento_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $evento_list->lStartRec > 1)
		$rs->Move($evento_list->lStartRec - 1);
}

// Initialize aggregate
$evento->RowType = EW_ROWTYPE_AGGREGATEINIT;
$evento_list->RenderRow();
$evento_list->lRowCnt = 0;
while (($evento->CurrentAction == "gridadd" || !$rs->EOF) &&
	$evento_list->lRecCount < $evento_list->lStopRec) {
	$evento_list->lRecCount++;
	if (intval($evento_list->lRecCount) >= intval($evento_list->lStartRec)) {
		$evento_list->lRowCnt++;

	// Init row class and style
	$evento->CssClass = "";
	$evento->CssStyle = "";
	$evento->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($evento->CurrentAction == "gridadd") {
		$evento_list->LoadDefaultValues(); // Load default values
	} else {
		$evento_list->LoadRowValues($rs); // Load row values
	}
	$evento->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$evento_list->RenderRow();

	// Render list options
	$evento_list->RenderListOptions();
?>
	<tr<?php echo $evento->RowAttributes() ?>>
<?php

// Render list options (body, left)
$evento_list->ListOptions->Render("body", "left");
?>
	<?php if ($evento->eve_nom->Visible) { // eve_nom ?>
		<td<?php echo $evento->eve_nom->CellAttributes() ?>>
<div<?php echo $evento->eve_nom->ViewAttributes() ?>><?php echo $evento->eve_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_lo1->Visible) { // eve_lo1 ?>
		<td<?php echo $evento->eve_lo1->CellAttributes() ?>>
<?php if ($evento->eve_lo1->HrefValue <> "" || $evento->eve_lo1->TooltipValue <> "") { ?>
<?php if (!empty($evento->eve_lo1->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_lo1->UploadPath, FALSE) . $evento->eve_lo1->Upload->DbValue) ?>&width=<?php echo $evento->eve_lo1->ImageWidth ?>&height=<?php echo $evento->eve_lo1->ImageHeight ?>" border=0<?php echo $evento->eve_lo1->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } else { ?>
<?php if (!empty($evento->eve_lo1->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_lo1->UploadPath, FALSE) . $evento->eve_lo1->Upload->DbValue) ?>&width=<?php echo $evento->eve_lo1->ImageWidth ?>&height=<?php echo $evento->eve_lo1->ImageHeight ?>" border=0<?php echo $evento->eve_lo1->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } ?>
</td>
	<?php } ?>
	<?php if ($evento->eve_tx1->Visible) { // eve_tx1 ?>
		<td<?php echo $evento->eve_tx1->CellAttributes() ?>>
<div<?php echo $evento->eve_tx1->ViewAttributes() ?>><?php echo $evento->eve_tx1->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_tit->Visible) { // eve_tit ?>
		<td<?php echo $evento->eve_tit->CellAttributes() ?>>
<div<?php echo $evento->eve_tit->ViewAttributes() ?>><?php echo $evento->eve_tit->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_tx2->Visible) { // eve_tx2 ?>
		<td<?php echo $evento->eve_tx2->CellAttributes() ?>>
<div<?php echo $evento->eve_tx2->ViewAttributes() ?>><?php echo $evento->eve_tx2->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_ftx->Visible) { // eve_ftx ?>
		<td<?php echo $evento->eve_ftx->CellAttributes() ?>>
<div<?php echo $evento->eve_ftx->ViewAttributes() ?>><?php echo $evento->eve_ftx->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_fi1_a->Visible) { // eve_fi1_a ?>
		<td<?php echo $evento->eve_fi1_a->CellAttributes() ?>>
<div<?php echo $evento->eve_fi1_a->ViewAttributes() ?>><?php echo $evento->eve_fi1_a->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_fi1_b->Visible) { // eve_fi1_b ?>
		<td<?php echo $evento->eve_fi1_b->CellAttributes() ?>>
<div<?php echo $evento->eve_fi1_b->ViewAttributes() ?>><?php echo $evento->eve_fi1_b->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_fi1_c->Visible) { // eve_fi1_c ?>
		<td<?php echo $evento->eve_fi1_c->CellAttributes() ?>>
<div<?php echo $evento->eve_fi1_c->ViewAttributes() ?>><?php echo $evento->eve_fi1_c->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_fi2_a->Visible) { // eve_fi2_a ?>
		<td<?php echo $evento->eve_fi2_a->CellAttributes() ?>>
<div<?php echo $evento->eve_fi2_a->ViewAttributes() ?>><?php echo $evento->eve_fi2_a->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_fi2_b->Visible) { // eve_fi2_b ?>
		<td<?php echo $evento->eve_fi2_b->CellAttributes() ?>>
<div<?php echo $evento->eve_fi2_b->ViewAttributes() ?>><?php echo $evento->eve_fi2_b->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_fi2_c->Visible) { // eve_fi2_c ?>
		<td<?php echo $evento->eve_fi2_c->CellAttributes() ?>>
<div<?php echo $evento->eve_fi2_c->ViewAttributes() ?>><?php echo $evento->eve_fi2_c->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_fi3_a->Visible) { // eve_fi3_a ?>
		<td<?php echo $evento->eve_fi3_a->CellAttributes() ?>>
<div<?php echo $evento->eve_fi3_a->ViewAttributes() ?>><?php echo $evento->eve_fi3_a->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_fi3_b->Visible) { // eve_fi3_b ?>
		<td<?php echo $evento->eve_fi3_b->CellAttributes() ?>>
<div<?php echo $evento->eve_fi3_b->ViewAttributes() ?>><?php echo $evento->eve_fi3_b->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_fi3_c->Visible) { // eve_fi3_c ?>
		<td<?php echo $evento->eve_fi3_c->CellAttributes() ?>>
<div<?php echo $evento->eve_fi3_c->ViewAttributes() ?>><?php echo $evento->eve_fi3_c->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($evento->eve_fi1->Visible) { // eve_fi1 ?>
		<td<?php echo $evento->eve_fi1->CellAttributes() ?>>
<?php if ($evento->eve_fi1->HrefValue <> "" || $evento->eve_fi1->TooltipValue <> "") { ?>
<?php if (!empty($evento->eve_fi1->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi1->UploadPath, FALSE) . $evento->eve_fi1->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi1->ImageWidth ?>&height=<?php echo $evento->eve_fi1->ImageHeight ?>" border=0<?php echo $evento->eve_fi1->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } else { ?>
<?php if (!empty($evento->eve_fi1->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi1->UploadPath, FALSE) . $evento->eve_fi1->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi1->ImageWidth ?>&height=<?php echo $evento->eve_fi1->ImageHeight ?>" border=0<?php echo $evento->eve_fi1->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } ?>
</td>
	<?php } ?>
	<?php if ($evento->eve_fi2->Visible) { // eve_fi2 ?>
		<td<?php echo $evento->eve_fi2->CellAttributes() ?>>
<?php if ($evento->eve_fi2->HrefValue <> "" || $evento->eve_fi2->TooltipValue <> "") { ?>
<?php if (!empty($evento->eve_fi2->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi2->UploadPath, FALSE) . $evento->eve_fi2->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi2->ImageWidth ?>&height=<?php echo $evento->eve_fi2->ImageHeight ?>" border=0<?php echo $evento->eve_fi2->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } else { ?>
<?php if (!empty($evento->eve_fi2->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi2->UploadPath, FALSE) . $evento->eve_fi2->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi2->ImageWidth ?>&height=<?php echo $evento->eve_fi2->ImageHeight ?>" border=0<?php echo $evento->eve_fi2->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } ?>
</td>
	<?php } ?>
	<?php if ($evento->eve_fi3->Visible) { // eve_fi3 ?>
		<td<?php echo $evento->eve_fi3->CellAttributes() ?>>
<?php if ($evento->eve_fi3->HrefValue <> "" || $evento->eve_fi3->TooltipValue <> "") { ?>
<?php if (!empty($evento->eve_fi3->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi3->UploadPath, FALSE) . $evento->eve_fi3->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi3->ImageWidth ?>&height=<?php echo $evento->eve_fi3->ImageHeight ?>" border=0<?php echo $evento->eve_fi3->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } else { ?>
<?php if (!empty($evento->eve_fi3->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi3->UploadPath, FALSE) . $evento->eve_fi3->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi3->ImageWidth ?>&height=<?php echo $evento->eve_fi3->ImageHeight ?>" border=0<?php echo $evento->eve_fi3->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } ?>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$evento_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($evento->CurrentAction <> "gridadd")
		$rs->MoveNext();
}
?>
</tbody>
</table>
<?php } ?>
</div>
</form>
<?php

// Close recordset
if ($rs)
	$rs->Close();
?>
<?php if ($evento->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($evento->CurrentAction <> "gridadd" && $evento->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($evento_list->Pager)) $evento_list->Pager = new cPrevNextPager($evento_list->lStartRec, $evento_list->lDisplayRecs, $evento_list->lTotalRecs) ?>
<?php if ($evento_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($evento_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $evento_list->PageUrl() ?>start=<?php echo $evento_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($evento_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $evento_list->PageUrl() ?>start=<?php echo $evento_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $evento_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($evento_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $evento_list->PageUrl() ?>start=<?php echo $evento_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($evento_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $evento_list->PageUrl() ?>start=<?php echo $evento_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $evento_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $evento_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $evento_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $evento_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($evento_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($evento_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="evento">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="5"<?php if ($evento_list->lDisplayRecs == 5) { ?> selected="selected"<?php } ?>>5</option>
<option value="10"<?php if ($evento_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($evento_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="30"<?php if ($evento_list->lDisplayRecs == 30) { ?> selected="selected"<?php } ?>>30</option>
<option value="50"<?php if ($evento_list->lDisplayRecs == 50) { ?> selected="selected"<?php } ?>>50</option>
<option value="100"<?php if ($evento_list->lDisplayRecs == 100) { ?> selected="selected"<?php } ?>>100</option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($evento_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($evento->Export == "" && $evento->CurrentAction == "") { ?>
<?php } ?>
<?php if ($evento->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$evento_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cevento_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'evento';

	// Page object name
	var $PageObjName = 'evento_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $evento;
		if ($evento->UseTokenInUrl) $PageUrl .= "t=" . $evento->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		if (@$_SESSION[EW_SESSION_MESSAGE] <> "") { // Append
			$_SESSION[EW_SESSION_MESSAGE] .= "<br>" . $v;
		} else {
			$_SESSION[EW_SESSION_MESSAGE] = $v;
		}
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage);
		if ($sMessage <> "") { // Message in Session, display
			echo "<p><span class=\"ewMessage\">" . $sMessage . "</span></p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $evento;
		if ($evento->UseTokenInUrl) {
			if ($objForm)
				return ($evento->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($evento->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cevento_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (evento)
		$GLOBALS["evento"] = new cevento();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["evento"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "eventodelete.php";
		$this->MultiUpdateUrl = "eventoupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'evento', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();

		// List options
		$this->ListOptions = new cListOptions();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $evento;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$evento->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$evento->Export = $_POST["exporttype"];
		} else {
			$evento->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $evento->Export; // Get export parameter, used in header
		$gsExportFile = $evento->TableVar; // Get export file, used in header

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}

	// Class variables
	var $ListOptions; // List options
	var $lDisplayRecs = 20;
	var $lStartRec;
	var $lStopRec;
	var $lTotalRecs = 0;
	var $lRecRange = 10;
	var $sSrchWhere = ""; // Search WHERE clause
	var $lRecCnt = 0; // Record count
	var $lEditRowCnt;
	var $lRowCnt;
	var $lRowIndex; // Row index
	var $lRecPerRow = 0;
	var $lColCnt = 0;
	var $sDbMasterFilter = ""; // Master filter
	var $sDbDetailFilter = ""; // Detail filter
	var $bMasterRecordExists;	
	var $sMultiSelectKey;
	var $RestoreSearch;

	//
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsSearchError, $Security, $evento;

		// Search filters
		$sSrchAdvanced = ""; // Advanced search filter
		$sSrchBasic = ""; // Basic search filter
		$sFilter = "";
		if ($this->IsPageRequest()) { // Validate request

			// Set up records per page
			$this->SetUpDisplayRecs();

			// Handle reset command
			$this->ResetCmd();

			// Set up list options
			$this->SetupListOptions();

			// Get basic search values
			$this->LoadBasicSearchValues();

			// Get and validate search values for advanced search
			$this->LoadSearchValues(); // Get search values
			if (!$this->ValidateSearch())
				$this->setMessage($gsSearchError);

			// Restore search parms from Session
			$this->RestoreSearchParms();

			// Call Recordset SearchValidated event
			$evento->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();

			// Get search criteria for advanced search
			if ($gsSearchError == "")
				$sSrchAdvanced = $this->AdvancedSearchWhere();
		}

		// Restore display records
		if ($evento->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $evento->getRecordsPerPage(); // Restore from Session
		} else {
			$this->lDisplayRecs = 20; // Load default
		}

		// Load Sorting Order
		$this->LoadSortOrder();

		// Build search criteria
		if ($sSrchAdvanced <> "")
			$this->sSrchWhere = ($this->sSrchWhere <> "") ? "(" . $this->sSrchWhere . ") AND (" . $sSrchAdvanced . ")" : $sSrchAdvanced;
		if ($sSrchBasic <> "")
			$this->sSrchWhere = ($this->sSrchWhere <> "") ? "(" . $this->sSrchWhere . ") AND (" . $sSrchBasic. ")" : $sSrchBasic;

		// Call Recordset_Searching event
		$evento->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			if ($sSrchAdvanced == "")
				$this->ResetAdvancedSearchParms();
			$evento->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$evento->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $evento->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$evento->setSessionWhere($sFilter);
		$evento->CurrentFilter = "";
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $evento;
		$sWrk = @$_GET[EW_TABLE_REC_PER_PAGE];
		if ($sWrk <> "") {
			if (is_numeric($sWrk)) {
				$this->lDisplayRecs = intval($sWrk);
			} else {
				if (strtolower($sWrk) == "all") { // Display all records
					$this->lDisplayRecs = -1;
				} else {
					$this->lDisplayRecs = 20; // Non-numeric, load default
				}
			}
			$evento->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$evento->setStartRecordNumber($this->lStartRec);
		}
	}

	// Advanced search WHERE clause based on QueryString
	function AdvancedSearchWhere() {
		global $Security, $evento;
		$sWhere = "";
		$this->BuildSearchSql($sWhere, $evento->eve_lug, FALSE); // eve_lug
		$this->BuildSearchSql($sWhere, $evento->eve_nom, FALSE); // eve_nom
		$this->BuildSearchSql($sWhere, $evento->eve_des, FALSE); // eve_des
		$this->BuildSearchSql($sWhere, $evento->eve_obj, FALSE); // eve_obj
		$this->BuildSearchSql($sWhere, $evento->eve_res, FALSE); // eve_res
		$this->BuildSearchSql($sWhere, $evento->eve_fei, FALSE); // eve_fei
		$this->BuildSearchSql($sWhere, $evento->eve_fef, FALSE); // eve_fef
		$this->BuildSearchSql($sWhere, $evento->eve_dis, FALSE); // eve_dis
		$this->BuildSearchSql($sWhere, $evento->eve_com, FALSE); // eve_com
		$this->BuildSearchSql($sWhere, $evento->eve_hom, FALSE); // eve_hom
		$this->BuildSearchSql($sWhere, $evento->eve_dem, FALSE); // eve_dem
		$this->BuildSearchSql($sWhere, $evento->eve_sta, FALSE); // eve_sta
		$this->BuildSearchSql($sWhere, $evento->eve_tx1, FALSE); // eve_tx1
		$this->BuildSearchSql($sWhere, $evento->eve_tit, FALSE); // eve_tit
		$this->BuildSearchSql($sWhere, $evento->eve_tx2, FALSE); // eve_tx2
		$this->BuildSearchSql($sWhere, $evento->eve_ftx, FALSE); // eve_ftx
		$this->BuildSearchSql($sWhere, $evento->eve_fi1_a, FALSE); // eve_fi1_a
		$this->BuildSearchSql($sWhere, $evento->eve_fi1_b, FALSE); // eve_fi1_b
		$this->BuildSearchSql($sWhere, $evento->eve_fi1_c, FALSE); // eve_fi1_c
		$this->BuildSearchSql($sWhere, $evento->eve_fi2_a, FALSE); // eve_fi2_a
		$this->BuildSearchSql($sWhere, $evento->eve_fi2_b, FALSE); // eve_fi2_b
		$this->BuildSearchSql($sWhere, $evento->eve_fi2_c, FALSE); // eve_fi2_c
		$this->BuildSearchSql($sWhere, $evento->eve_fi3_a, FALSE); // eve_fi3_a
		$this->BuildSearchSql($sWhere, $evento->eve_fi3_b, FALSE); // eve_fi3_b
		$this->BuildSearchSql($sWhere, $evento->eve_fi3_c, FALSE); // eve_fi3_c

		// Set up search parm
		if ($sWhere <> "") {
			$this->SetSearchParm($evento->eve_lug); // eve_lug
			$this->SetSearchParm($evento->eve_nom); // eve_nom
			$this->SetSearchParm($evento->eve_des); // eve_des
			$this->SetSearchParm($evento->eve_obj); // eve_obj
			$this->SetSearchParm($evento->eve_res); // eve_res
			$this->SetSearchParm($evento->eve_fei); // eve_fei
			$this->SetSearchParm($evento->eve_fef); // eve_fef
			$this->SetSearchParm($evento->eve_dis); // eve_dis
			$this->SetSearchParm($evento->eve_com); // eve_com
			$this->SetSearchParm($evento->eve_hom); // eve_hom
			$this->SetSearchParm($evento->eve_dem); // eve_dem
			$this->SetSearchParm($evento->eve_sta); // eve_sta
			$this->SetSearchParm($evento->eve_tx1); // eve_tx1
			$this->SetSearchParm($evento->eve_tit); // eve_tit
			$this->SetSearchParm($evento->eve_tx2); // eve_tx2
			$this->SetSearchParm($evento->eve_ftx); // eve_ftx
			$this->SetSearchParm($evento->eve_fi1_a); // eve_fi1_a
			$this->SetSearchParm($evento->eve_fi1_b); // eve_fi1_b
			$this->SetSearchParm($evento->eve_fi1_c); // eve_fi1_c
			$this->SetSearchParm($evento->eve_fi2_a); // eve_fi2_a
			$this->SetSearchParm($evento->eve_fi2_b); // eve_fi2_b
			$this->SetSearchParm($evento->eve_fi2_c); // eve_fi2_c
			$this->SetSearchParm($evento->eve_fi3_a); // eve_fi3_a
			$this->SetSearchParm($evento->eve_fi3_b); // eve_fi3_b
			$this->SetSearchParm($evento->eve_fi3_c); // eve_fi3_c
		}
		return $sWhere;
	}

	// Build search SQL
	function BuildSearchSql(&$Where, &$Fld, $MultiValue) {
		$FldParm = substr($Fld->FldVar, 2);		
		$FldVal = $Fld->AdvancedSearch->SearchValue; // @$_GET["x_$FldParm"]
		$FldOpr = $Fld->AdvancedSearch->SearchOperator; // @$_GET["z_$FldParm"]
		$FldCond = $Fld->AdvancedSearch->SearchCondition; // @$_GET["v_$FldParm"]
		$FldVal2 = $Fld->AdvancedSearch->SearchValue2; // @$_GET["y_$FldParm"]
		$FldOpr2 = $Fld->AdvancedSearch->SearchOperator2; // @$_GET["w_$FldParm"]
		$sWrk = "";

		//$FldVal = ew_StripSlashes($FldVal);
		if (is_array($FldVal)) $FldVal = implode(",", $FldVal);

		//$FldVal2 = ew_StripSlashes($FldVal2);
		if (is_array($FldVal2)) $FldVal2 = implode(",", $FldVal2);
		$FldOpr = strtoupper(trim($FldOpr));
		if ($FldOpr == "") $FldOpr = "=";
		$FldOpr2 = strtoupper(trim($FldOpr2));
		if ($FldOpr2 == "") $FldOpr2 = "=";
		if (EW_SEARCH_MULTI_VALUE_OPTION == 1 || $FldOpr <> "LIKE" ||
			($FldOpr2 <> "LIKE" && $FldVal2 <> ""))
			$MultiValue = FALSE;
		if ($MultiValue) {
			$sWrk1 = ($FldVal <> "") ? ew_GetMultiSearchSql($Fld, $FldVal) : ""; // Field value 1
			$sWrk2 = ($FldVal2 <> "") ? ew_GetMultiSearchSql($Fld, $FldVal2) : ""; // Field value 2
			$sWrk = $sWrk1; // Build final SQL
			if ($sWrk2 <> "")
				$sWrk = ($sWrk <> "") ? "($sWrk) $FldCond ($sWrk2)" : $sWrk2;
		} else {
			$FldVal = $this->ConvertSearchValue($Fld, $FldVal);
			$FldVal2 = $this->ConvertSearchValue($Fld, $FldVal2);
			$sWrk = ew_GetSearchSql($Fld, $FldVal, $FldOpr, $FldCond, $FldVal2, $FldOpr2);
		}
		if ($sWrk <> "") {
			if ($Where <> "") $Where .= " AND ";
			$Where .= "(" . $sWrk . ")";
		}
	}

	// Set search parameters
	function SetSearchParm(&$Fld) {
		global $evento;
		$FldParm = substr($Fld->FldVar, 2);
		$FldVal = $Fld->AdvancedSearch->SearchValue; // @$_GET["x_$FldParm"]
		$FldVal = ew_StripSlashes($FldVal);
		if (is_array($FldVal)) $FldVal = implode(",", $FldVal);
		$FldVal2 = $Fld->AdvancedSearch->SearchValue2; // @$_GET["y_$FldParm"]
		$FldVal2 = ew_StripSlashes($FldVal2);
		if (is_array($FldVal2)) $FldVal2 = implode(",", $FldVal2);
		$evento->setAdvancedSearch("x_$FldParm", $FldVal);
		$evento->setAdvancedSearch("z_$FldParm", $Fld->AdvancedSearch->SearchOperator); // @$_GET["z_$FldParm"]
		$evento->setAdvancedSearch("v_$FldParm", $Fld->AdvancedSearch->SearchCondition); // @$_GET["v_$FldParm"]
		$evento->setAdvancedSearch("y_$FldParm", $FldVal2);
		$evento->setAdvancedSearch("w_$FldParm", $Fld->AdvancedSearch->SearchOperator2); // @$_GET["w_$FldParm"]
	}

	// Get search parameters
	function GetSearchParm(&$Fld) {
		global $evento;
		$FldParm = substr($Fld->FldVar, 2);
		$Fld->AdvancedSearch->SearchValue = $evento->GetAdvancedSearch("x_$FldParm");
		$Fld->AdvancedSearch->SearchOperator = $evento->GetAdvancedSearch("z_$FldParm");
		$Fld->AdvancedSearch->SearchCondition = $evento->GetAdvancedSearch("v_$FldParm");
		$Fld->AdvancedSearch->SearchValue2 = $evento->GetAdvancedSearch("y_$FldParm");
		$Fld->AdvancedSearch->SearchOperator2 = $evento->GetAdvancedSearch("w_$FldParm");
	}

	// Convert search value
	function ConvertSearchValue(&$Fld, $FldVal) {
		$Value = $FldVal;
		if ($Fld->FldDataType == EW_DATATYPE_BOOLEAN) {
			if ($FldVal <> "") $Value = ($FldVal == "1") ? $Fld->TrueValue : $Fld->FalseValue;
		} elseif ($Fld->FldDataType == EW_DATATYPE_DATE) {
			if ($FldVal <> "") $Value = ew_UnFormatDateTime($FldVal, $Fld->FldDateTimeFormat);
		}
		return $Value;
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $evento;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $evento->eve_tx1, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $evento->eve_tit, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $evento->eve_tx2, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $evento->eve_fi1_a, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $evento->eve_fi2_a, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $evento->eve_fi3_a, $Keyword);
		return $sWhere;
	}

	// Build basic search SQL
	function BuildBasicSearchSql(&$Where, &$Fld, $Keyword) {
		$sFldExpression = ($Fld->FldVirtualExpression <> "") ? $Fld->FldVirtualExpression : $Fld->FldExpression;
		$lFldDataType = ($Fld->FldIsVirtual) ? EW_DATATYPE_STRING : $Fld->FldDataType;
		if ($lFldDataType == EW_DATATYPE_NUMBER) {
			$sWrk = $sFldExpression . " = " . ew_QuotedValue($Keyword, $lFldDataType);
		} else {
			$sWrk = $sFldExpression . " LIKE " . ew_QuotedValue("%" . $Keyword . "%", $lFldDataType);
		}
		if ($Where <> "") $Where .= " OR ";
		$Where .= $sWrk;
	}

	// Return basic search WHERE clause based on search keyword and type
	function BasicSearchWhere() {
		global $Security, $evento;
		$sSearchStr = "";
		$sSearchKeyword = $evento->BasicSearchKeyword;
		$sSearchType = $evento->BasicSearchType;
		if ($sSearchKeyword <> "") {
			$sSearch = trim($sSearchKeyword);
			if ($sSearchType <> "") {
				while (strpos($sSearch, "  ") !== FALSE)
					$sSearch = str_replace("  ", " ", $sSearch);
				$arKeyword = explode(" ", trim($sSearch));
				foreach ($arKeyword as $sKeyword) {
					if ($sSearchStr <> "") $sSearchStr .= " " . $sSearchType . " ";
					$sSearchStr .= "(" . $this->BasicSearchSQL($sKeyword) . ")";
				}
			} else {
				$sSearchStr = $this->BasicSearchSQL($sSearch);
			}
		}
		if ($sSearchKeyword <> "") {
			$evento->setSessionBasicSearchKeyword($sSearchKeyword);
			$evento->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $evento;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$evento->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();

		// Clear advanced search parameters
		$this->ResetAdvancedSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $evento;
		$evento->setSessionBasicSearchKeyword("");
		$evento->setSessionBasicSearchType("");
	}

	// Clear all advanced search parameters
	function ResetAdvancedSearchParms() {
		global $evento;
		$evento->setAdvancedSearch("x_eve_lug", "");
		$evento->setAdvancedSearch("x_eve_nom", "");
		$evento->setAdvancedSearch("x_eve_des", "");
		$evento->setAdvancedSearch("x_eve_obj", "");
		$evento->setAdvancedSearch("x_eve_res", "");
		$evento->setAdvancedSearch("x_eve_fei", "");
		$evento->setAdvancedSearch("z_eve_fei", "");
		$evento->setAdvancedSearch("y_eve_fei", "");
		$evento->setAdvancedSearch("x_eve_fef", "");
		$evento->setAdvancedSearch("z_eve_fef", "");
		$evento->setAdvancedSearch("y_eve_fef", "");
		$evento->setAdvancedSearch("x_eve_dis", "");
		$evento->setAdvancedSearch("x_eve_com", "");
		$evento->setAdvancedSearch("x_eve_hom", "");
		$evento->setAdvancedSearch("x_eve_dem", "");
		$evento->setAdvancedSearch("x_eve_sta", "");
		$evento->setAdvancedSearch("x_eve_tx1", "");
		$evento->setAdvancedSearch("x_eve_tit", "");
		$evento->setAdvancedSearch("x_eve_tx2", "");
		$evento->setAdvancedSearch("x_eve_ftx", "");
		$evento->setAdvancedSearch("x_eve_fi1_a", "");
		$evento->setAdvancedSearch("x_eve_fi1_b", "");
		$evento->setAdvancedSearch("x_eve_fi1_c", "");
		$evento->setAdvancedSearch("x_eve_fi2_a", "");
		$evento->setAdvancedSearch("x_eve_fi2_b", "");
		$evento->setAdvancedSearch("x_eve_fi2_c", "");
		$evento->setAdvancedSearch("x_eve_fi3_a", "");
		$evento->setAdvancedSearch("x_eve_fi3_b", "");
		$evento->setAdvancedSearch("x_eve_fi3_c", "");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $evento;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_lug"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_nom"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_des"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_obj"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_res"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_fei"] <> "") $bRestore = FALSE;
		if (@$_GET["y_eve_fei"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_fef"] <> "") $bRestore = FALSE;
		if (@$_GET["y_eve_fef"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_dis"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_com"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_hom"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_dem"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_sta"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_tx1"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_tit"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_tx2"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_ftx"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_fi1_a"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_fi1_b"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_fi1_c"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_fi2_a"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_fi2_b"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_fi2_c"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_fi3_a"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_fi3_b"] <> "") $bRestore = FALSE;
		if (@$_GET["x_eve_fi3_c"] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$evento->BasicSearchKeyword = $evento->getSessionBasicSearchKeyword();
			$evento->BasicSearchType = $evento->getSessionBasicSearchType();

			// Restore advanced search values
			$this->GetSearchParm($evento->eve_lug);
			$this->GetSearchParm($evento->eve_nom);
			$this->GetSearchParm($evento->eve_des);
			$this->GetSearchParm($evento->eve_obj);
			$this->GetSearchParm($evento->eve_res);
			$this->GetSearchParm($evento->eve_fei);
			$this->GetSearchParm($evento->eve_fef);
			$this->GetSearchParm($evento->eve_dis);
			$this->GetSearchParm($evento->eve_com);
			$this->GetSearchParm($evento->eve_hom);
			$this->GetSearchParm($evento->eve_dem);
			$this->GetSearchParm($evento->eve_sta);
			$this->GetSearchParm($evento->eve_tx1);
			$this->GetSearchParm($evento->eve_tit);
			$this->GetSearchParm($evento->eve_tx2);
			$this->GetSearchParm($evento->eve_ftx);
			$this->GetSearchParm($evento->eve_fi1_a);
			$this->GetSearchParm($evento->eve_fi1_b);
			$this->GetSearchParm($evento->eve_fi1_c);
			$this->GetSearchParm($evento->eve_fi2_a);
			$this->GetSearchParm($evento->eve_fi2_b);
			$this->GetSearchParm($evento->eve_fi2_c);
			$this->GetSearchParm($evento->eve_fi3_a);
			$this->GetSearchParm($evento->eve_fi3_b);
			$this->GetSearchParm($evento->eve_fi3_c);
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $evento;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$evento->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$evento->CurrentOrderType = @$_GET["ordertype"];
			$evento->UpdateSort($evento->eve_nom); // eve_nom
			$evento->UpdateSort($evento->eve_lo1); // eve_lo1
			$evento->UpdateSort($evento->eve_tx1); // eve_tx1
			$evento->UpdateSort($evento->eve_tit); // eve_tit
			$evento->UpdateSort($evento->eve_tx2); // eve_tx2
			$evento->UpdateSort($evento->eve_ftx); // eve_ftx
			$evento->UpdateSort($evento->eve_fi1_a); // eve_fi1_a
			$evento->UpdateSort($evento->eve_fi1_b); // eve_fi1_b
			$evento->UpdateSort($evento->eve_fi1_c); // eve_fi1_c
			$evento->UpdateSort($evento->eve_fi2_a); // eve_fi2_a
			$evento->UpdateSort($evento->eve_fi2_b); // eve_fi2_b
			$evento->UpdateSort($evento->eve_fi2_c); // eve_fi2_c
			$evento->UpdateSort($evento->eve_fi3_a); // eve_fi3_a
			$evento->UpdateSort($evento->eve_fi3_b); // eve_fi3_b
			$evento->UpdateSort($evento->eve_fi3_c); // eve_fi3_c
			$evento->UpdateSort($evento->eve_fi1); // eve_fi1
			$evento->UpdateSort($evento->eve_fi2); // eve_fi2
			$evento->UpdateSort($evento->eve_fi3); // eve_fi3
			$evento->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $evento;
		$sOrderBy = $evento->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($evento->SqlOrderBy() <> "") {
				$sOrderBy = $evento->SqlOrderBy();
				$evento->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $evento;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$evento->setSessionOrderBy($sOrderBy);
				$evento->eve_nom->setSort("");
				$evento->eve_lo1->setSort("");
				$evento->eve_tx1->setSort("");
				$evento->eve_tit->setSort("");
				$evento->eve_tx2->setSort("");
				$evento->eve_ftx->setSort("");
				$evento->eve_fi1_a->setSort("");
				$evento->eve_fi1_b->setSort("");
				$evento->eve_fi1_c->setSort("");
				$evento->eve_fi2_a->setSort("");
				$evento->eve_fi2_b->setSort("");
				$evento->eve_fi2_c->setSort("");
				$evento->eve_fi3_a->setSort("");
				$evento->eve_fi3_b->setSort("");
				$evento->eve_fi3_c->setSort("");
				$evento->eve_fi1->setSort("");
				$evento->eve_fi2->setSort("");
				$evento->eve_fi3->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$evento->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $evento;

		// "view"
		$this->ListOptions->Add("view");
		$item =& $this->ListOptions->Items["view"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// "edit"
		$this->ListOptions->Add("edit");
		$item =& $this->ListOptions->Items["edit"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// Call ListOptions_Load event
		$this->ListOptions_Load();
		if ($evento->Export <> "" ||
			$evento->CurrentAction == "gridadd" ||
			$evento->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $evento;
		$this->ListOptions->LoadDefault();

		// "view"
		$oListOpt =& $this->ListOptions->Items["view"];
		if ($oListOpt->Visible)
			$oListOpt->Body = "<a href=\"" . $this->ViewUrl . "\">" . $Language->Phrase("ViewLink") . "</a>";

		// "edit"
		$oListOpt =& $this->ListOptions->Items["edit"];
		if ($oListOpt->Visible) {
			$oListOpt->Body = "<a href=\"" . $this->EditUrl . "\">" . $Language->Phrase("EditLink") . "</a>";
		}
		$this->RenderListOptionsExt();

		// Call ListOptions_Rendered event
		$this->ListOptions_Rendered();
	}

	function RenderListOptionsExt() {
		global $Security, $Language, $evento;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $evento;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$evento->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$evento->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $evento->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$evento->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$evento->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$evento->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $evento;
		$evento->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$evento->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	//  Load search values for validation
	function LoadSearchValues() {
		global $objForm, $evento;

		// Load search values
		// eve_lug

		$evento->eve_lug->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_lug"]);
		$evento->eve_lug->AdvancedSearch->SearchOperator = @$_GET["z_eve_lug"];

		// eve_nom
		$evento->eve_nom->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_nom"]);
		$evento->eve_nom->AdvancedSearch->SearchOperator = @$_GET["z_eve_nom"];

		// eve_des
		$evento->eve_des->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_des"]);
		$evento->eve_des->AdvancedSearch->SearchOperator = @$_GET["z_eve_des"];

		// eve_obj
		$evento->eve_obj->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_obj"]);
		$evento->eve_obj->AdvancedSearch->SearchOperator = @$_GET["z_eve_obj"];

		// eve_res
		$evento->eve_res->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_res"]);
		$evento->eve_res->AdvancedSearch->SearchOperator = @$_GET["z_eve_res"];

		// eve_fei
		$evento->eve_fei->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_fei"]);
		$evento->eve_fei->AdvancedSearch->SearchOperator = @$_GET["z_eve_fei"];
		$evento->eve_fei->AdvancedSearch->SearchCondition = @$_GET["v_eve_fei"];
		$evento->eve_fei->AdvancedSearch->SearchValue2 = ew_StripSlashes(@$_GET["y_eve_fei"]);
		$evento->eve_fei->AdvancedSearch->SearchOperator2 = @$_GET["w_eve_fei"];

		// eve_fef
		$evento->eve_fef->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_fef"]);
		$evento->eve_fef->AdvancedSearch->SearchOperator = @$_GET["z_eve_fef"];
		$evento->eve_fef->AdvancedSearch->SearchCondition = @$_GET["v_eve_fef"];
		$evento->eve_fef->AdvancedSearch->SearchValue2 = ew_StripSlashes(@$_GET["y_eve_fef"]);
		$evento->eve_fef->AdvancedSearch->SearchOperator2 = @$_GET["w_eve_fef"];

		// eve_dis
		$evento->eve_dis->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_dis"]);
		$evento->eve_dis->AdvancedSearch->SearchOperator = @$_GET["z_eve_dis"];

		// eve_com
		$evento->eve_com->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_com"]);
		$evento->eve_com->AdvancedSearch->SearchOperator = @$_GET["z_eve_com"];

		// eve_hom
		$evento->eve_hom->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_hom"]);
		$evento->eve_hom->AdvancedSearch->SearchOperator = @$_GET["z_eve_hom"];

		// eve_dem
		$evento->eve_dem->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_dem"]);
		$evento->eve_dem->AdvancedSearch->SearchOperator = @$_GET["z_eve_dem"];

		// eve_sta
		$evento->eve_sta->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_sta"]);
		$evento->eve_sta->AdvancedSearch->SearchOperator = @$_GET["z_eve_sta"];

		// eve_tx1
		$evento->eve_tx1->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_tx1"]);
		$evento->eve_tx1->AdvancedSearch->SearchOperator = @$_GET["z_eve_tx1"];

		// eve_tit
		$evento->eve_tit->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_tit"]);
		$evento->eve_tit->AdvancedSearch->SearchOperator = @$_GET["z_eve_tit"];

		// eve_tx2
		$evento->eve_tx2->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_tx2"]);
		$evento->eve_tx2->AdvancedSearch->SearchOperator = @$_GET["z_eve_tx2"];

		// eve_ftx
		$evento->eve_ftx->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_ftx"]);
		$evento->eve_ftx->AdvancedSearch->SearchOperator = @$_GET["z_eve_ftx"];

		// eve_fi1_a
		$evento->eve_fi1_a->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_fi1_a"]);
		$evento->eve_fi1_a->AdvancedSearch->SearchOperator = @$_GET["z_eve_fi1_a"];

		// eve_fi1_b
		$evento->eve_fi1_b->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_fi1_b"]);
		$evento->eve_fi1_b->AdvancedSearch->SearchOperator = @$_GET["z_eve_fi1_b"];

		// eve_fi1_c
		$evento->eve_fi1_c->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_fi1_c"]);
		$evento->eve_fi1_c->AdvancedSearch->SearchOperator = @$_GET["z_eve_fi1_c"];

		// eve_fi2_a
		$evento->eve_fi2_a->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_fi2_a"]);
		$evento->eve_fi2_a->AdvancedSearch->SearchOperator = @$_GET["z_eve_fi2_a"];

		// eve_fi2_b
		$evento->eve_fi2_b->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_fi2_b"]);
		$evento->eve_fi2_b->AdvancedSearch->SearchOperator = @$_GET["z_eve_fi2_b"];

		// eve_fi2_c
		$evento->eve_fi2_c->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_fi2_c"]);
		$evento->eve_fi2_c->AdvancedSearch->SearchOperator = @$_GET["z_eve_fi2_c"];

		// eve_fi3_a
		$evento->eve_fi3_a->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_fi3_a"]);
		$evento->eve_fi3_a->AdvancedSearch->SearchOperator = @$_GET["z_eve_fi3_a"];

		// eve_fi3_b
		$evento->eve_fi3_b->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_fi3_b"]);
		$evento->eve_fi3_b->AdvancedSearch->SearchOperator = @$_GET["z_eve_fi3_b"];

		// eve_fi3_c
		$evento->eve_fi3_c->AdvancedSearch->SearchValue = ew_StripSlashes(@$_GET["x_eve_fi3_c"]);
		$evento->eve_fi3_c->AdvancedSearch->SearchOperator = @$_GET["z_eve_fi3_c"];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $evento;

		// Call Recordset Selecting event
		$evento->Recordset_Selecting($evento->CurrentFilter);

		// Load List page SQL
		$sSql = $evento->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$evento->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $evento;
		$sFilter = $evento->KeyFilter();

		// Call Row Selecting event
		$evento->Row_Selecting($sFilter);

		// Load SQL based on filter
		$evento->CurrentFilter = $sFilter;
		$sSql = $evento->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$evento->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $evento;
		$evento->eve_cod->setDbValue($rs->fields('eve_cod'));
		$evento->eve_evt_cod->setDbValue($rs->fields('eve_evt_cod'));
		$evento->eve_dep_cod->setDbValue($rs->fields('eve_dep_cod'));
		$evento->eve_prv_cod->setDbValue($rs->fields('eve_prv_cod'));
		$evento->eve_mun_cod->setDbValue($rs->fields('eve_mun_cod'));
		$evento->eve_com_cod->setDbValue($rs->fields('eve_com_cod'));
		$evento->eve_lug->setDbValue($rs->fields('eve_lug'));
		$evento->eve_nom->setDbValue($rs->fields('eve_nom'));
		$evento->eve_des->setDbValue($rs->fields('eve_des'));
		$evento->eve_obj->setDbValue($rs->fields('eve_obj'));
		$evento->eve_res->setDbValue($rs->fields('eve_res'));
		$evento->eve_dur->setDbValue($rs->fields('eve_dur'));
		$evento->eve_fei->setDbValue($rs->fields('eve_fei'));
		$evento->eve_fef->setDbValue($rs->fields('eve_fef'));
		$evento->eve_dis->setDbValue($rs->fields('eve_dis'));
		$evento->eve_com->setDbValue($rs->fields('eve_com'));
		$evento->eve_hom->setDbValue($rs->fields('eve_hom'));
		$evento->eve_muj->setDbValue($rs->fields('eve_muj'));
		$evento->eve_for->setDbValue($rs->fields('eve_for'));
		$evento->eve_dem->setDbValue($rs->fields('eve_dem'));
		$evento->eve_sta->setDbValue($rs->fields('eve_sta'));
		$evento->eve_lo1->Upload->DbValue = $rs->fields('eve_lo1');
		$evento->eve_tx1->setDbValue($rs->fields('eve_tx1'));
		$evento->eve_tit->setDbValue($rs->fields('eve_tit'));
		$evento->eve_tx2->setDbValue($rs->fields('eve_tx2'));
		$evento->eve_ftx->setDbValue($rs->fields('eve_ftx'));
		$evento->eve_fi1_a->setDbValue($rs->fields('eve_fi1_a'));
		$evento->eve_fi1_b->setDbValue($rs->fields('eve_fi1_b'));
		$evento->eve_fi1_c->setDbValue($rs->fields('eve_fi1_c'));
		$evento->eve_fi2_a->setDbValue($rs->fields('eve_fi2_a'));
		$evento->eve_fi2_b->setDbValue($rs->fields('eve_fi2_b'));
		$evento->eve_fi2_c->setDbValue($rs->fields('eve_fi2_c'));
		$evento->eve_fi3_a->setDbValue($rs->fields('eve_fi3_a'));
		$evento->eve_fi3_b->setDbValue($rs->fields('eve_fi3_b'));
		$evento->eve_fi3_c->setDbValue($rs->fields('eve_fi3_c'));
		$evento->eve_fi1->Upload->DbValue = $rs->fields('eve_fi1');
		$evento->eve_fi2->Upload->DbValue = $rs->fields('eve_fi2');
		$evento->eve_fi3->Upload->DbValue = $rs->fields('eve_fi3');
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $evento;

		// Initialize URLs
		$this->ViewUrl = $evento->ViewUrl();
		$this->EditUrl = $evento->EditUrl();
		$this->InlineEditUrl = $evento->InlineEditUrl();
		$this->CopyUrl = $evento->CopyUrl();
		$this->InlineCopyUrl = $evento->InlineCopyUrl();
		$this->DeleteUrl = $evento->DeleteUrl();

		// Call Row_Rendering event
		$evento->Row_Rendering();

		// Common render codes for all row types
		// eve_nom

		$evento->eve_nom->CellCssStyle = ""; $evento->eve_nom->CellCssClass = "";
		$evento->eve_nom->CellAttrs = array(); $evento->eve_nom->ViewAttrs = array(); $evento->eve_nom->EditAttrs = array();

		// eve_lo1
		$evento->eve_lo1->CellCssStyle = ""; $evento->eve_lo1->CellCssClass = "";
		$evento->eve_lo1->CellAttrs = array(); $evento->eve_lo1->ViewAttrs = array(); $evento->eve_lo1->EditAttrs = array();

		// eve_tx1
		$evento->eve_tx1->CellCssStyle = ""; $evento->eve_tx1->CellCssClass = "";
		$evento->eve_tx1->CellAttrs = array(); $evento->eve_tx1->ViewAttrs = array(); $evento->eve_tx1->EditAttrs = array();

		// eve_tit
		$evento->eve_tit->CellCssStyle = ""; $evento->eve_tit->CellCssClass = "";
		$evento->eve_tit->CellAttrs = array(); $evento->eve_tit->ViewAttrs = array(); $evento->eve_tit->EditAttrs = array();

		// eve_tx2
		$evento->eve_tx2->CellCssStyle = "width: 200px;"; $evento->eve_tx2->CellCssClass = "";
		$evento->eve_tx2->CellAttrs = array(); $evento->eve_tx2->ViewAttrs = array(); $evento->eve_tx2->EditAttrs = array();

		// eve_ftx
		$evento->eve_ftx->CellCssStyle = ""; $evento->eve_ftx->CellCssClass = "";
		$evento->eve_ftx->CellAttrs = array(); $evento->eve_ftx->ViewAttrs = array(); $evento->eve_ftx->EditAttrs = array();

		// eve_fi1_a
		$evento->eve_fi1_a->CellCssStyle = ""; $evento->eve_fi1_a->CellCssClass = "";
		$evento->eve_fi1_a->CellAttrs = array(); $evento->eve_fi1_a->ViewAttrs = array(); $evento->eve_fi1_a->EditAttrs = array();

		// eve_fi1_b
		$evento->eve_fi1_b->CellCssStyle = ""; $evento->eve_fi1_b->CellCssClass = "";
		$evento->eve_fi1_b->CellAttrs = array(); $evento->eve_fi1_b->ViewAttrs = array(); $evento->eve_fi1_b->EditAttrs = array();

		// eve_fi1_c
		$evento->eve_fi1_c->CellCssStyle = ""; $evento->eve_fi1_c->CellCssClass = "";
		$evento->eve_fi1_c->CellAttrs = array(); $evento->eve_fi1_c->ViewAttrs = array(); $evento->eve_fi1_c->EditAttrs = array();

		// eve_fi2_a
		$evento->eve_fi2_a->CellCssStyle = ""; $evento->eve_fi2_a->CellCssClass = "";
		$evento->eve_fi2_a->CellAttrs = array(); $evento->eve_fi2_a->ViewAttrs = array(); $evento->eve_fi2_a->EditAttrs = array();

		// eve_fi2_b
		$evento->eve_fi2_b->CellCssStyle = ""; $evento->eve_fi2_b->CellCssClass = "";
		$evento->eve_fi2_b->CellAttrs = array(); $evento->eve_fi2_b->ViewAttrs = array(); $evento->eve_fi2_b->EditAttrs = array();

		// eve_fi2_c
		$evento->eve_fi2_c->CellCssStyle = ""; $evento->eve_fi2_c->CellCssClass = "";
		$evento->eve_fi2_c->CellAttrs = array(); $evento->eve_fi2_c->ViewAttrs = array(); $evento->eve_fi2_c->EditAttrs = array();

		// eve_fi3_a
		$evento->eve_fi3_a->CellCssStyle = ""; $evento->eve_fi3_a->CellCssClass = "";
		$evento->eve_fi3_a->CellAttrs = array(); $evento->eve_fi3_a->ViewAttrs = array(); $evento->eve_fi3_a->EditAttrs = array();

		// eve_fi3_b
		$evento->eve_fi3_b->CellCssStyle = ""; $evento->eve_fi3_b->CellCssClass = "";
		$evento->eve_fi3_b->CellAttrs = array(); $evento->eve_fi3_b->ViewAttrs = array(); $evento->eve_fi3_b->EditAttrs = array();

		// eve_fi3_c
		$evento->eve_fi3_c->CellCssStyle = ""; $evento->eve_fi3_c->CellCssClass = "";
		$evento->eve_fi3_c->CellAttrs = array(); $evento->eve_fi3_c->ViewAttrs = array(); $evento->eve_fi3_c->EditAttrs = array();

		// eve_fi1
		$evento->eve_fi1->CellCssStyle = ""; $evento->eve_fi1->CellCssClass = "";
		$evento->eve_fi1->CellAttrs = array(); $evento->eve_fi1->ViewAttrs = array(); $evento->eve_fi1->EditAttrs = array();

		// eve_fi2
		$evento->eve_fi2->CellCssStyle = ""; $evento->eve_fi2->CellCssClass = "";
		$evento->eve_fi2->CellAttrs = array(); $evento->eve_fi2->ViewAttrs = array(); $evento->eve_fi2->EditAttrs = array();

		// eve_fi3
		$evento->eve_fi3->CellCssStyle = ""; $evento->eve_fi3->CellCssClass = "";
		$evento->eve_fi3->CellAttrs = array(); $evento->eve_fi3->ViewAttrs = array(); $evento->eve_fi3->EditAttrs = array();
		if ($evento->RowType == EW_ROWTYPE_VIEW) { // View row

			// eve_nom
			$evento->eve_nom->ViewValue = $evento->eve_nom->CurrentValue;
			$evento->eve_nom->CssStyle = "";
			$evento->eve_nom->CssClass = "";
			$evento->eve_nom->ViewCustomAttributes = "";

			// eve_des
			$evento->eve_des->ViewValue = $evento->eve_des->CurrentValue;
			$evento->eve_des->CssStyle = "";
			$evento->eve_des->CssClass = "";
			$evento->eve_des->ViewCustomAttributes = "";

			// eve_obj
			$evento->eve_obj->ViewValue = $evento->eve_obj->CurrentValue;
			$evento->eve_obj->CssStyle = "";
			$evento->eve_obj->CssClass = "";
			$evento->eve_obj->ViewCustomAttributes = "";

			// eve_res
			$evento->eve_res->ViewValue = $evento->eve_res->CurrentValue;
			$evento->eve_res->CssStyle = "";
			$evento->eve_res->CssClass = "";
			$evento->eve_res->ViewCustomAttributes = "";

			// eve_lo1
			if (!ew_Empty($evento->eve_lo1->Upload->DbValue)) {
				$evento->eve_lo1->ViewValue = $evento->eve_lo1->Upload->DbValue;
				$evento->eve_lo1->ImageWidth = 120;
				$evento->eve_lo1->ImageHeight = 0;
				$evento->eve_lo1->ImageAlt = $evento->eve_lo1->FldAlt();
			} else {
				$evento->eve_lo1->ViewValue = "";
			}
			$evento->eve_lo1->CssStyle = "";
			$evento->eve_lo1->CssClass = "";
			$evento->eve_lo1->ViewCustomAttributes = "";

			// eve_tx1
			$evento->eve_tx1->ViewValue = $evento->eve_tx1->CurrentValue;
			$evento->eve_tx1->CssStyle = "";
			$evento->eve_tx1->CssClass = "";
			$evento->eve_tx1->ViewCustomAttributes = "";

			// eve_tit
			$evento->eve_tit->ViewValue = $evento->eve_tit->CurrentValue;
			$evento->eve_tit->CssStyle = "";
			$evento->eve_tit->CssClass = "";
			$evento->eve_tit->ViewCustomAttributes = "";

			// eve_tx2
			$evento->eve_tx2->ViewValue = $evento->eve_tx2->CurrentValue;
			$evento->eve_tx2->CssStyle = "";
			$evento->eve_tx2->CssClass = "";
			$evento->eve_tx2->ViewCustomAttributes = "";

			// eve_ftx
			$evento->eve_ftx->ViewValue = $evento->eve_ftx->CurrentValue;
			$evento->eve_ftx->CssStyle = "";
			$evento->eve_ftx->CssClass = "";
			$evento->eve_ftx->ViewCustomAttributes = "";

			// eve_fi1_a
			$evento->eve_fi1_a->ViewValue = $evento->eve_fi1_a->CurrentValue;
			$evento->eve_fi1_a->CssStyle = "";
			$evento->eve_fi1_a->CssClass = "";
			$evento->eve_fi1_a->ViewCustomAttributes = "";

			// eve_fi1_b
			$evento->eve_fi1_b->ViewValue = $evento->eve_fi1_b->CurrentValue;
			$evento->eve_fi1_b->CssStyle = "";
			$evento->eve_fi1_b->CssClass = "";
			$evento->eve_fi1_b->ViewCustomAttributes = "";

			// eve_fi1_c
			$evento->eve_fi1_c->ViewValue = $evento->eve_fi1_c->CurrentValue;
			$evento->eve_fi1_c->CssStyle = "";
			$evento->eve_fi1_c->CssClass = "";
			$evento->eve_fi1_c->ViewCustomAttributes = "";

			// eve_fi2_a
			$evento->eve_fi2_a->ViewValue = $evento->eve_fi2_a->CurrentValue;
			$evento->eve_fi2_a->CssStyle = "";
			$evento->eve_fi2_a->CssClass = "";
			$evento->eve_fi2_a->ViewCustomAttributes = "";

			// eve_fi2_b
			$evento->eve_fi2_b->ViewValue = $evento->eve_fi2_b->CurrentValue;
			$evento->eve_fi2_b->CssStyle = "";
			$evento->eve_fi2_b->CssClass = "";
			$evento->eve_fi2_b->ViewCustomAttributes = "";

			// eve_fi2_c
			$evento->eve_fi2_c->ViewValue = $evento->eve_fi2_c->CurrentValue;
			$evento->eve_fi2_c->CssStyle = "";
			$evento->eve_fi2_c->CssClass = "";
			$evento->eve_fi2_c->ViewCustomAttributes = "";

			// eve_fi3_a
			$evento->eve_fi3_a->ViewValue = $evento->eve_fi3_a->CurrentValue;
			$evento->eve_fi3_a->CssStyle = "";
			$evento->eve_fi3_a->CssClass = "";
			$evento->eve_fi3_a->ViewCustomAttributes = "";

			// eve_fi3_b
			$evento->eve_fi3_b->ViewValue = $evento->eve_fi3_b->CurrentValue;
			$evento->eve_fi3_b->CssStyle = "";
			$evento->eve_fi3_b->CssClass = "";
			$evento->eve_fi3_b->ViewCustomAttributes = "";

			// eve_fi3_c
			$evento->eve_fi3_c->ViewValue = $evento->eve_fi3_c->CurrentValue;
			$evento->eve_fi3_c->CssStyle = "";
			$evento->eve_fi3_c->CssClass = "";
			$evento->eve_fi3_c->ViewCustomAttributes = "";

			// eve_fi1
			if (!ew_Empty($evento->eve_fi1->Upload->DbValue)) {
				$evento->eve_fi1->ViewValue = $evento->eve_fi1->Upload->DbValue;
				$evento->eve_fi1->ImageWidth = 120;
				$evento->eve_fi1->ImageHeight = 0;
				$evento->eve_fi1->ImageAlt = $evento->eve_fi1->FldAlt();
			} else {
				$evento->eve_fi1->ViewValue = "";
			}
			$evento->eve_fi1->CssStyle = "";
			$evento->eve_fi1->CssClass = "";
			$evento->eve_fi1->ViewCustomAttributes = "";

			// eve_fi2
			if (!ew_Empty($evento->eve_fi2->Upload->DbValue)) {
				$evento->eve_fi2->ViewValue = $evento->eve_fi2->Upload->DbValue;
				$evento->eve_fi2->ImageWidth = 120;
				$evento->eve_fi2->ImageHeight = 0;
				$evento->eve_fi2->ImageAlt = $evento->eve_fi2->FldAlt();
			} else {
				$evento->eve_fi2->ViewValue = "";
			}
			$evento->eve_fi2->CssStyle = "";
			$evento->eve_fi2->CssClass = "";
			$evento->eve_fi2->ViewCustomAttributes = "";

			// eve_fi3
			if (!ew_Empty($evento->eve_fi3->Upload->DbValue)) {
				$evento->eve_fi3->ViewValue = $evento->eve_fi3->Upload->DbValue;
				$evento->eve_fi3->ImageWidth = 120;
				$evento->eve_fi3->ImageHeight = 0;
				$evento->eve_fi3->ImageAlt = $evento->eve_fi3->FldAlt();
			} else {
				$evento->eve_fi3->ViewValue = "";
			}
			$evento->eve_fi3->CssStyle = "";
			$evento->eve_fi3->CssClass = "";
			$evento->eve_fi3->ViewCustomAttributes = "";

			// eve_nom
			$evento->eve_nom->HrefValue = "";
			$evento->eve_nom->TooltipValue = "";

			// eve_lo1
			$evento->eve_lo1->HrefValue = "";
			$evento->eve_lo1->TooltipValue = "";

			// eve_tx1
			$evento->eve_tx1->HrefValue = "";
			$evento->eve_tx1->TooltipValue = "";

			// eve_tit
			$evento->eve_tit->HrefValue = "";
			$evento->eve_tit->TooltipValue = "";

			// eve_tx2
			$evento->eve_tx2->HrefValue = "";
			$evento->eve_tx2->TooltipValue = "";

			// eve_ftx
			$evento->eve_ftx->HrefValue = "";
			$evento->eve_ftx->TooltipValue = "";

			// eve_fi1_a
			$evento->eve_fi1_a->HrefValue = "";
			$evento->eve_fi1_a->TooltipValue = "";

			// eve_fi1_b
			$evento->eve_fi1_b->HrefValue = "";
			$evento->eve_fi1_b->TooltipValue = "";

			// eve_fi1_c
			$evento->eve_fi1_c->HrefValue = "";
			$evento->eve_fi1_c->TooltipValue = "";

			// eve_fi2_a
			$evento->eve_fi2_a->HrefValue = "";
			$evento->eve_fi2_a->TooltipValue = "";

			// eve_fi2_b
			$evento->eve_fi2_b->HrefValue = "";
			$evento->eve_fi2_b->TooltipValue = "";

			// eve_fi2_c
			$evento->eve_fi2_c->HrefValue = "";
			$evento->eve_fi2_c->TooltipValue = "";

			// eve_fi3_a
			$evento->eve_fi3_a->HrefValue = "";
			$evento->eve_fi3_a->TooltipValue = "";

			// eve_fi3_b
			$evento->eve_fi3_b->HrefValue = "";
			$evento->eve_fi3_b->TooltipValue = "";

			// eve_fi3_c
			$evento->eve_fi3_c->HrefValue = "";
			$evento->eve_fi3_c->TooltipValue = "";

			// eve_fi1
			$evento->eve_fi1->HrefValue = "";
			$evento->eve_fi1->TooltipValue = "";

			// eve_fi2
			$evento->eve_fi2->HrefValue = "";
			$evento->eve_fi2->TooltipValue = "";

			// eve_fi3
			$evento->eve_fi3->HrefValue = "";
			$evento->eve_fi3->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($evento->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$evento->Row_Rendered();
	}

	// Validate search
	function ValidateSearch() {
		global $gsSearchError, $evento;

		// Initialize
		$gsSearchError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return TRUE;

		// Return validate result
		$ValidateSearch = ($gsSearchError == "");

		// Call Form_CustomValidate event
		$sFormCustomError = "";
		$ValidateSearch = $ValidateSearch && $this->Form_CustomValidate($sFormCustomError);
		if ($sFormCustomError <> "") {
			if ($gsSearchError <> "") $gsSearchError .= "<br>";
			$gsSearchError .= $sFormCustomError;
		}
		return $ValidateSearch;
	}

	// Load advanced search
	function LoadAdvancedSearch() {
		global $evento;
		$evento->eve_lug->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_lug");
		$evento->eve_nom->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_nom");
		$evento->eve_des->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_des");
		$evento->eve_obj->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_obj");
		$evento->eve_res->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_res");
		$evento->eve_fei->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fei");
		$evento->eve_fei->AdvancedSearch->SearchOperator = $evento->getAdvancedSearch("z_eve_fei");
		$evento->eve_fei->AdvancedSearch->SearchValue2 = $evento->getAdvancedSearch("y_eve_fei");
		$evento->eve_fef->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fef");
		$evento->eve_fef->AdvancedSearch->SearchOperator = $evento->getAdvancedSearch("z_eve_fef");
		$evento->eve_fef->AdvancedSearch->SearchValue2 = $evento->getAdvancedSearch("y_eve_fef");
		$evento->eve_dis->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_dis");
		$evento->eve_com->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_com");
		$evento->eve_hom->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_hom");
		$evento->eve_dem->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_dem");
		$evento->eve_sta->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_sta");
		$evento->eve_tx1->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_tx1");
		$evento->eve_tit->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_tit");
		$evento->eve_tx2->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_tx2");
		$evento->eve_ftx->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_ftx");
		$evento->eve_fi1_a->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi1_a");
		$evento->eve_fi1_b->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi1_b");
		$evento->eve_fi1_c->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi1_c");
		$evento->eve_fi2_a->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi2_a");
		$evento->eve_fi2_b->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi2_b");
		$evento->eve_fi2_c->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi2_c");
		$evento->eve_fi3_a->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi3_a");
		$evento->eve_fi3_b->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi3_b");
		$evento->eve_fi3_c->AdvancedSearch->SearchValue = $evento->getAdvancedSearch("x_eve_fi3_c");
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	function Message_Showing(&$msg) {

		// Example:
		//$msg = "your new message";

	}

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}

	// ListOptions Load event
	function ListOptions_Load() {

		// Example: 
		//$this->ListOptions->Add("new");
		//$this->ListOptions->Items["new"]->OnLeft = TRUE; // Link on left
		//$this->ListOptions->MoveItem("new", 0); // Move to first column

	}

	// ListOptions Rendered event
	function ListOptions_Rendered() {

		// Example: 
		//$this->ListOptions->Items["new"]->Body = "xxx";

	}
}
?>
