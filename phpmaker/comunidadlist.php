<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "comunidadinfo.php" ?>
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
$comunidad_list = new ccomunidad_list();
$Page =& $comunidad_list;

// Page init
$comunidad_list->Page_Init();

// Page main
$comunidad_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($comunidad->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var comunidad_list = new ew_Page("comunidad_list");

// page properties
comunidad_list.PageID = "list"; // page ID
comunidad_list.FormID = "fcomunidadlist"; // form ID
var EW_PAGE_ID = comunidad_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
comunidad_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
comunidad_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
comunidad_list.ValidateRequired = false; // no JavaScript validation
<?php } ?>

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
<?php if ($comunidad->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$comunidad_list->lTotalRecs = $comunidad->SelectRecordCount();
	} else {
		if ($rs = $comunidad_list->LoadRecordset())
			$comunidad_list->lTotalRecs = $rs->RecordCount();
	}
	$comunidad_list->lStartRec = 1;
	if ($comunidad_list->lDisplayRecs <= 0 || ($comunidad->Export <> "" && $comunidad->ExportAll)) // Display all records
		$comunidad_list->lDisplayRecs = $comunidad_list->lTotalRecs;
	if (!($comunidad->Export <> "" && $comunidad->ExportAll))
		$comunidad_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $comunidad_list->LoadRecordset($comunidad_list->lStartRec-1, $comunidad_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $comunidad->TableCaption() ?>
<?php if ($comunidad->Export == "" && $comunidad->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $comunidad_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $comunidad_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $comunidad_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $comunidad_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($comunidad->Export == "" && $comunidad->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(comunidad_list);" style="text-decoration: none;"><img id="comunidad_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="comunidad_list_SearchPanel">
<form name="fcomunidadlistsrch" id="fcomunidadlistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="comunidad">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($comunidad->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $comunidad_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($comunidad->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($comunidad->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($comunidad->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$comunidad_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fcomunidadlist" id="fcomunidadlist" class="ewForm" action="" method="post">
<div id="gmp_comunidad" class="ewGridMiddlePanel">
<?php if ($comunidad_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $comunidad->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$comunidad_list->RenderListOptions();

// Render list options (header, left)
$comunidad_list->ListOptions->Render("header", "left");
?>
<?php if ($comunidad->com_dep_cod->Visible) { // com_dep_cod ?>
	<?php if ($comunidad->SortUrl($comunidad->com_dep_cod) == "") { ?>
		<td><?php echo $comunidad->com_dep_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $comunidad->SortUrl($comunidad->com_dep_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $comunidad->com_dep_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($comunidad->com_dep_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($comunidad->com_dep_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($comunidad->com_prv_cod->Visible) { // com_prv_cod ?>
	<?php if ($comunidad->SortUrl($comunidad->com_prv_cod) == "") { ?>
		<td><?php echo $comunidad->com_prv_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $comunidad->SortUrl($comunidad->com_prv_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $comunidad->com_prv_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($comunidad->com_prv_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($comunidad->com_prv_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($comunidad->com_mun_cod->Visible) { // com_mun_cod ?>
	<?php if ($comunidad->SortUrl($comunidad->com_mun_cod) == "") { ?>
		<td><?php echo $comunidad->com_mun_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $comunidad->SortUrl($comunidad->com_mun_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $comunidad->com_mun_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($comunidad->com_mun_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($comunidad->com_mun_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($comunidad->com_cor->Visible) { // com_cor ?>
	<?php if ($comunidad->SortUrl($comunidad->com_cor) == "") { ?>
		<td><?php echo $comunidad->com_cor->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $comunidad->SortUrl($comunidad->com_cor) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $comunidad->com_cor->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($comunidad->com_cor->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($comunidad->com_cor->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($comunidad->com_cod->Visible) { // com_cod ?>
	<?php if ($comunidad->SortUrl($comunidad->com_cod) == "") { ?>
		<td><?php echo $comunidad->com_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $comunidad->SortUrl($comunidad->com_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $comunidad->com_cod->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($comunidad->com_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($comunidad->com_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($comunidad->com_nom->Visible) { // com_nom ?>
	<?php if ($comunidad->SortUrl($comunidad->com_nom) == "") { ?>
		<td><?php echo $comunidad->com_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $comunidad->SortUrl($comunidad->com_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $comunidad->com_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($comunidad->com_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($comunidad->com_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($comunidad->com_clo->Visible) { // com_clo ?>
	<?php if ($comunidad->SortUrl($comunidad->com_clo) == "") { ?>
		<td><?php echo $comunidad->com_clo->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $comunidad->SortUrl($comunidad->com_clo) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $comunidad->com_clo->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($comunidad->com_clo->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($comunidad->com_clo->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($comunidad->com_pob->Visible) { // com_pob ?>
	<?php if ($comunidad->SortUrl($comunidad->com_pob) == "") { ?>
		<td><?php echo $comunidad->com_pob->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $comunidad->SortUrl($comunidad->com_pob) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $comunidad->com_pob->FldCaption() ?></td><td style="width: 10px;"><?php if ($comunidad->com_pob->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($comunidad->com_pob->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($comunidad->com_hom->Visible) { // com_hom ?>
	<?php if ($comunidad->SortUrl($comunidad->com_hom) == "") { ?>
		<td><?php echo $comunidad->com_hom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $comunidad->SortUrl($comunidad->com_hom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $comunidad->com_hom->FldCaption() ?></td><td style="width: 10px;"><?php if ($comunidad->com_hom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($comunidad->com_hom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($comunidad->com_muj->Visible) { // com_muj ?>
	<?php if ($comunidad->SortUrl($comunidad->com_muj) == "") { ?>
		<td><?php echo $comunidad->com_muj->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $comunidad->SortUrl($comunidad->com_muj) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $comunidad->com_muj->FldCaption() ?></td><td style="width: 10px;"><?php if ($comunidad->com_muj->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($comunidad->com_muj->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($comunidad->com_viv->Visible) { // com_viv ?>
	<?php if ($comunidad->SortUrl($comunidad->com_viv) == "") { ?>
		<td><?php echo $comunidad->com_viv->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $comunidad->SortUrl($comunidad->com_viv) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $comunidad->com_viv->FldCaption() ?></td><td style="width: 10px;"><?php if ($comunidad->com_viv->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($comunidad->com_viv->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$comunidad_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($comunidad->ExportAll && $comunidad->Export <> "") {
	$comunidad_list->lStopRec = $comunidad_list->lTotalRecs;
} else {
	$comunidad_list->lStopRec = $comunidad_list->lStartRec + $comunidad_list->lDisplayRecs - 1; // Set the last record to display
}
$comunidad_list->lRecCount = $comunidad_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $comunidad_list->lStartRec > 1)
		$rs->Move($comunidad_list->lStartRec - 1);
}

// Initialize aggregate
$comunidad->RowType = EW_ROWTYPE_AGGREGATEINIT;
$comunidad_list->RenderRow();
$comunidad_list->lRowCnt = 0;
while (($comunidad->CurrentAction == "gridadd" || !$rs->EOF) &&
	$comunidad_list->lRecCount < $comunidad_list->lStopRec) {
	$comunidad_list->lRecCount++;
	if (intval($comunidad_list->lRecCount) >= intval($comunidad_list->lStartRec)) {
		$comunidad_list->lRowCnt++;

	// Init row class and style
	$comunidad->CssClass = "";
	$comunidad->CssStyle = "";
	$comunidad->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($comunidad->CurrentAction == "gridadd") {
		$comunidad_list->LoadDefaultValues(); // Load default values
	} else {
		$comunidad_list->LoadRowValues($rs); // Load row values
	}
	$comunidad->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$comunidad_list->RenderRow();

	// Render list options
	$comunidad_list->RenderListOptions();
?>
	<tr<?php echo $comunidad->RowAttributes() ?>>
<?php

// Render list options (body, left)
$comunidad_list->ListOptions->Render("body", "left");
?>
	<?php if ($comunidad->com_dep_cod->Visible) { // com_dep_cod ?>
		<td<?php echo $comunidad->com_dep_cod->CellAttributes() ?>>
<div<?php echo $comunidad->com_dep_cod->ViewAttributes() ?>><?php echo $comunidad->com_dep_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($comunidad->com_prv_cod->Visible) { // com_prv_cod ?>
		<td<?php echo $comunidad->com_prv_cod->CellAttributes() ?>>
<div<?php echo $comunidad->com_prv_cod->ViewAttributes() ?>><?php echo $comunidad->com_prv_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($comunidad->com_mun_cod->Visible) { // com_mun_cod ?>
		<td<?php echo $comunidad->com_mun_cod->CellAttributes() ?>>
<div<?php echo $comunidad->com_mun_cod->ViewAttributes() ?>><?php echo $comunidad->com_mun_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($comunidad->com_cor->Visible) { // com_cor ?>
		<td<?php echo $comunidad->com_cor->CellAttributes() ?>>
<div<?php echo $comunidad->com_cor->ViewAttributes() ?>><?php echo $comunidad->com_cor->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($comunidad->com_cod->Visible) { // com_cod ?>
		<td<?php echo $comunidad->com_cod->CellAttributes() ?>>
<div<?php echo $comunidad->com_cod->ViewAttributes() ?>><?php echo $comunidad->com_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($comunidad->com_nom->Visible) { // com_nom ?>
		<td<?php echo $comunidad->com_nom->CellAttributes() ?>>
<div<?php echo $comunidad->com_nom->ViewAttributes() ?>><?php echo $comunidad->com_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($comunidad->com_clo->Visible) { // com_clo ?>
		<td<?php echo $comunidad->com_clo->CellAttributes() ?>>
<div<?php echo $comunidad->com_clo->ViewAttributes() ?>><?php echo $comunidad->com_clo->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($comunidad->com_pob->Visible) { // com_pob ?>
		<td<?php echo $comunidad->com_pob->CellAttributes() ?>>
<div<?php echo $comunidad->com_pob->ViewAttributes() ?>><?php echo $comunidad->com_pob->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($comunidad->com_hom->Visible) { // com_hom ?>
		<td<?php echo $comunidad->com_hom->CellAttributes() ?>>
<div<?php echo $comunidad->com_hom->ViewAttributes() ?>><?php echo $comunidad->com_hom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($comunidad->com_muj->Visible) { // com_muj ?>
		<td<?php echo $comunidad->com_muj->CellAttributes() ?>>
<div<?php echo $comunidad->com_muj->ViewAttributes() ?>><?php echo $comunidad->com_muj->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($comunidad->com_viv->Visible) { // com_viv ?>
		<td<?php echo $comunidad->com_viv->CellAttributes() ?>>
<div<?php echo $comunidad->com_viv->ViewAttributes() ?>><?php echo $comunidad->com_viv->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$comunidad_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($comunidad->CurrentAction <> "gridadd")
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
<?php if ($comunidad->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($comunidad->CurrentAction <> "gridadd" && $comunidad->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($comunidad_list->Pager)) $comunidad_list->Pager = new cPrevNextPager($comunidad_list->lStartRec, $comunidad_list->lDisplayRecs, $comunidad_list->lTotalRecs) ?>
<?php if ($comunidad_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($comunidad_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $comunidad_list->PageUrl() ?>start=<?php echo $comunidad_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($comunidad_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $comunidad_list->PageUrl() ?>start=<?php echo $comunidad_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $comunidad_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($comunidad_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $comunidad_list->PageUrl() ?>start=<?php echo $comunidad_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($comunidad_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $comunidad_list->PageUrl() ?>start=<?php echo $comunidad_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $comunidad_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $comunidad_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $comunidad_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $comunidad_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($comunidad_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($comunidad_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="comunidad">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($comunidad_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($comunidad_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($comunidad_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($comunidad->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($comunidad_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $comunidad_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($comunidad->Export == "" && $comunidad->CurrentAction == "") { ?>
<?php } ?>
<?php if ($comunidad->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$comunidad_list->Page_Terminate();
?>
<?php

//
// Page class
//
class ccomunidad_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'comunidad';

	// Page object name
	var $PageObjName = 'comunidad_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $comunidad;
		if ($comunidad->UseTokenInUrl) $PageUrl .= "t=" . $comunidad->TableVar . "&"; // Add page token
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
		global $objForm, $comunidad;
		if ($comunidad->UseTokenInUrl) {
			if ($objForm)
				return ($comunidad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($comunidad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccomunidad_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (comunidad)
		$GLOBALS["comunidad"] = new ccomunidad();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["comunidad"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "comunidaddelete.php";
		$this->MultiUpdateUrl = "comunidadupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'comunidad', TRUE);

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
		global $comunidad;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$comunidad->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$comunidad->Export = $_POST["exporttype"];
		} else {
			$comunidad->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $comunidad->Export; // Get export parameter, used in header
		$gsExportFile = $comunidad->TableVar; // Get export file, used in header
		if ($comunidad->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($comunidad->Export == "word") {
			header('Content-Type: application/vnd.ms-word');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.doc');
		}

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
		global $objForm, $Language, $gsSearchError, $Security, $comunidad;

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

			// Restore search parms from Session
			$this->RestoreSearchParms();

			// Call Recordset SearchValidated event
			$comunidad->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($comunidad->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $comunidad->getRecordsPerPage(); // Restore from Session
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
		$comunidad->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$comunidad->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$comunidad->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $comunidad->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$comunidad->setSessionWhere($sFilter);
		$comunidad->CurrentFilter = "";

		// Export data only
		if (in_array($comunidad->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($comunidad->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $comunidad;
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
			$comunidad->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$comunidad->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $comunidad;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $comunidad->com_prv_cod, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $comunidad->com_mun_cod, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $comunidad->com_cor, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $comunidad->com_cod, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $comunidad->com_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $comunidad->com_clo, $Keyword);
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
		global $Security, $comunidad;
		$sSearchStr = "";
		$sSearchKeyword = $comunidad->BasicSearchKeyword;
		$sSearchType = $comunidad->BasicSearchType;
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
			$comunidad->setSessionBasicSearchKeyword($sSearchKeyword);
			$comunidad->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $comunidad;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$comunidad->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $comunidad;
		$comunidad->setSessionBasicSearchKeyword("");
		$comunidad->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $comunidad;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$comunidad->BasicSearchKeyword = $comunidad->getSessionBasicSearchKeyword();
			$comunidad->BasicSearchType = $comunidad->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $comunidad;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$comunidad->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$comunidad->CurrentOrderType = @$_GET["ordertype"];
			$comunidad->UpdateSort($comunidad->com_dep_cod); // com_dep_cod
			$comunidad->UpdateSort($comunidad->com_prv_cod); // com_prv_cod
			$comunidad->UpdateSort($comunidad->com_mun_cod); // com_mun_cod
			$comunidad->UpdateSort($comunidad->com_cor); // com_cor
			$comunidad->UpdateSort($comunidad->com_cod); // com_cod
			$comunidad->UpdateSort($comunidad->com_nom); // com_nom
			$comunidad->UpdateSort($comunidad->com_clo); // com_clo
			$comunidad->UpdateSort($comunidad->com_pob); // com_pob
			$comunidad->UpdateSort($comunidad->com_hom); // com_hom
			$comunidad->UpdateSort($comunidad->com_muj); // com_muj
			$comunidad->UpdateSort($comunidad->com_viv); // com_viv
			$comunidad->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $comunidad;
		$sOrderBy = $comunidad->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($comunidad->SqlOrderBy() <> "") {
				$sOrderBy = $comunidad->SqlOrderBy();
				$comunidad->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $comunidad;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$comunidad->setSessionOrderBy($sOrderBy);
				$comunidad->com_dep_cod->setSort("");
				$comunidad->com_prv_cod->setSort("");
				$comunidad->com_mun_cod->setSort("");
				$comunidad->com_cor->setSort("");
				$comunidad->com_cod->setSort("");
				$comunidad->com_nom->setSort("");
				$comunidad->com_clo->setSort("");
				$comunidad->com_pob->setSort("");
				$comunidad->com_hom->setSort("");
				$comunidad->com_muj->setSort("");
				$comunidad->com_viv->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$comunidad->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $comunidad;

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

		// "delete"
		$this->ListOptions->Add("delete");
		$item =& $this->ListOptions->Items["delete"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// Call ListOptions_Load event
		$this->ListOptions_Load();
		if ($comunidad->Export <> "" ||
			$comunidad->CurrentAction == "gridadd" ||
			$comunidad->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $comunidad;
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

		// "delete"
		$oListOpt =& $this->ListOptions->Items["delete"];
		if ($oListOpt->Visible)
			$oListOpt->Body = "<a" . "" . " href=\"" . $this->DeleteUrl . "\">" . $Language->Phrase("DeleteLink") . "</a>";
		$this->RenderListOptionsExt();

		// Call ListOptions_Rendered event
		$this->ListOptions_Rendered();
	}

	function RenderListOptionsExt() {
		global $Security, $Language, $comunidad;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $comunidad;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$comunidad->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$comunidad->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $comunidad->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$comunidad->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$comunidad->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$comunidad->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $comunidad;
		$comunidad->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$comunidad->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $comunidad;

		// Call Recordset Selecting event
		$comunidad->Recordset_Selecting($comunidad->CurrentFilter);

		// Load List page SQL
		$sSql = $comunidad->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$comunidad->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $comunidad;
		$sFilter = $comunidad->KeyFilter();

		// Call Row Selecting event
		$comunidad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$comunidad->CurrentFilter = $sFilter;
		$sSql = $comunidad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$comunidad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $comunidad;
		$comunidad->com_dep_cod->setDbValue($rs->fields('com_dep_cod'));
		$comunidad->com_prv_cod->setDbValue($rs->fields('com_prv_cod'));
		$comunidad->com_mun_cod->setDbValue($rs->fields('com_mun_cod'));
		$comunidad->com_cor->setDbValue($rs->fields('com_cor'));
		$comunidad->com_cod->setDbValue($rs->fields('com_cod'));
		$comunidad->com_nom->setDbValue($rs->fields('com_nom'));
		$comunidad->com_clo->setDbValue($rs->fields('com_clo'));
		$comunidad->com_pob->setDbValue($rs->fields('com_pob'));
		$comunidad->com_hom->setDbValue($rs->fields('com_hom'));
		$comunidad->com_muj->setDbValue($rs->fields('com_muj'));
		$comunidad->com_viv->setDbValue($rs->fields('com_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $comunidad;

		// Initialize URLs
		$this->ViewUrl = $comunidad->ViewUrl();
		$this->EditUrl = $comunidad->EditUrl();
		$this->InlineEditUrl = $comunidad->InlineEditUrl();
		$this->CopyUrl = $comunidad->CopyUrl();
		$this->InlineCopyUrl = $comunidad->InlineCopyUrl();
		$this->DeleteUrl = $comunidad->DeleteUrl();

		// Call Row_Rendering event
		$comunidad->Row_Rendering();

		// Common render codes for all row types
		// com_dep_cod

		$comunidad->com_dep_cod->CellCssStyle = ""; $comunidad->com_dep_cod->CellCssClass = "";
		$comunidad->com_dep_cod->CellAttrs = array(); $comunidad->com_dep_cod->ViewAttrs = array(); $comunidad->com_dep_cod->EditAttrs = array();

		// com_prv_cod
		$comunidad->com_prv_cod->CellCssStyle = ""; $comunidad->com_prv_cod->CellCssClass = "";
		$comunidad->com_prv_cod->CellAttrs = array(); $comunidad->com_prv_cod->ViewAttrs = array(); $comunidad->com_prv_cod->EditAttrs = array();

		// com_mun_cod
		$comunidad->com_mun_cod->CellCssStyle = ""; $comunidad->com_mun_cod->CellCssClass = "";
		$comunidad->com_mun_cod->CellAttrs = array(); $comunidad->com_mun_cod->ViewAttrs = array(); $comunidad->com_mun_cod->EditAttrs = array();

		// com_cor
		$comunidad->com_cor->CellCssStyle = ""; $comunidad->com_cor->CellCssClass = "";
		$comunidad->com_cor->CellAttrs = array(); $comunidad->com_cor->ViewAttrs = array(); $comunidad->com_cor->EditAttrs = array();

		// com_cod
		$comunidad->com_cod->CellCssStyle = ""; $comunidad->com_cod->CellCssClass = "";
		$comunidad->com_cod->CellAttrs = array(); $comunidad->com_cod->ViewAttrs = array(); $comunidad->com_cod->EditAttrs = array();

		// com_nom
		$comunidad->com_nom->CellCssStyle = ""; $comunidad->com_nom->CellCssClass = "";
		$comunidad->com_nom->CellAttrs = array(); $comunidad->com_nom->ViewAttrs = array(); $comunidad->com_nom->EditAttrs = array();

		// com_clo
		$comunidad->com_clo->CellCssStyle = ""; $comunidad->com_clo->CellCssClass = "";
		$comunidad->com_clo->CellAttrs = array(); $comunidad->com_clo->ViewAttrs = array(); $comunidad->com_clo->EditAttrs = array();

		// com_pob
		$comunidad->com_pob->CellCssStyle = ""; $comunidad->com_pob->CellCssClass = "";
		$comunidad->com_pob->CellAttrs = array(); $comunidad->com_pob->ViewAttrs = array(); $comunidad->com_pob->EditAttrs = array();

		// com_hom
		$comunidad->com_hom->CellCssStyle = ""; $comunidad->com_hom->CellCssClass = "";
		$comunidad->com_hom->CellAttrs = array(); $comunidad->com_hom->ViewAttrs = array(); $comunidad->com_hom->EditAttrs = array();

		// com_muj
		$comunidad->com_muj->CellCssStyle = ""; $comunidad->com_muj->CellCssClass = "";
		$comunidad->com_muj->CellAttrs = array(); $comunidad->com_muj->ViewAttrs = array(); $comunidad->com_muj->EditAttrs = array();

		// com_viv
		$comunidad->com_viv->CellCssStyle = ""; $comunidad->com_viv->CellCssClass = "";
		$comunidad->com_viv->CellAttrs = array(); $comunidad->com_viv->ViewAttrs = array(); $comunidad->com_viv->EditAttrs = array();
		if ($comunidad->RowType == EW_ROWTYPE_VIEW) { // View row

			// com_dep_cod
			if (strval($comunidad->com_dep_cod->CurrentValue) <> "") {
				$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($comunidad->com_dep_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$comunidad->com_dep_cod->ViewValue = $rswrk->fields('dep_nom');
					$rswrk->Close();
				} else {
					$comunidad->com_dep_cod->ViewValue = $comunidad->com_dep_cod->CurrentValue;
				}
			} else {
				$comunidad->com_dep_cod->ViewValue = NULL;
			}
			$comunidad->com_dep_cod->CssStyle = "";
			$comunidad->com_dep_cod->CssClass = "";
			$comunidad->com_dep_cod->ViewCustomAttributes = "";

			// com_prv_cod
			if (strval($comunidad->com_prv_cod->CurrentValue) <> "") {
				$sFilterWrk = "`prv_cod` = '" . ew_AdjustSql($comunidad->com_prv_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `prv_nom` FROM `provincia`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$comunidad->com_prv_cod->ViewValue = $rswrk->fields('prv_nom');
					$rswrk->Close();
				} else {
					$comunidad->com_prv_cod->ViewValue = $comunidad->com_prv_cod->CurrentValue;
				}
			} else {
				$comunidad->com_prv_cod->ViewValue = NULL;
			}
			$comunidad->com_prv_cod->CssStyle = "";
			$comunidad->com_prv_cod->CssClass = "";
			$comunidad->com_prv_cod->ViewCustomAttributes = "";

			// com_mun_cod
			if (strval($comunidad->com_mun_cod->CurrentValue) <> "") {
				$sFilterWrk = "`mun_cod` = '" . ew_AdjustSql($comunidad->com_mun_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `mun_nom` FROM `municipio`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$comunidad->com_mun_cod->ViewValue = $rswrk->fields('mun_nom');
					$rswrk->Close();
				} else {
					$comunidad->com_mun_cod->ViewValue = $comunidad->com_mun_cod->CurrentValue;
				}
			} else {
				$comunidad->com_mun_cod->ViewValue = NULL;
			}
			$comunidad->com_mun_cod->CssStyle = "";
			$comunidad->com_mun_cod->CssClass = "";
			$comunidad->com_mun_cod->ViewCustomAttributes = "";

			// com_cor
			$comunidad->com_cor->ViewValue = $comunidad->com_cor->CurrentValue;
			$comunidad->com_cor->CssStyle = "";
			$comunidad->com_cor->CssClass = "";
			$comunidad->com_cor->ViewCustomAttributes = "";

			// com_cod
			$comunidad->com_cod->ViewValue = $comunidad->com_cod->CurrentValue;
			$comunidad->com_cod->CssStyle = "";
			$comunidad->com_cod->CssClass = "";
			$comunidad->com_cod->ViewCustomAttributes = "";

			// com_nom
			$comunidad->com_nom->ViewValue = $comunidad->com_nom->CurrentValue;
			$comunidad->com_nom->CssStyle = "";
			$comunidad->com_nom->CssClass = "";
			$comunidad->com_nom->ViewCustomAttributes = "";

			// com_clo
			$comunidad->com_clo->ViewValue = $comunidad->com_clo->CurrentValue;
			$comunidad->com_clo->CssStyle = "";
			$comunidad->com_clo->CssClass = "";
			$comunidad->com_clo->ViewCustomAttributes = "";

			// com_pob
			$comunidad->com_pob->ViewValue = $comunidad->com_pob->CurrentValue;
			$comunidad->com_pob->CssStyle = "";
			$comunidad->com_pob->CssClass = "";
			$comunidad->com_pob->ViewCustomAttributes = "";

			// com_hom
			$comunidad->com_hom->ViewValue = $comunidad->com_hom->CurrentValue;
			$comunidad->com_hom->CssStyle = "";
			$comunidad->com_hom->CssClass = "";
			$comunidad->com_hom->ViewCustomAttributes = "";

			// com_muj
			$comunidad->com_muj->ViewValue = $comunidad->com_muj->CurrentValue;
			$comunidad->com_muj->CssStyle = "";
			$comunidad->com_muj->CssClass = "";
			$comunidad->com_muj->ViewCustomAttributes = "";

			// com_viv
			$comunidad->com_viv->ViewValue = $comunidad->com_viv->CurrentValue;
			$comunidad->com_viv->CssStyle = "";
			$comunidad->com_viv->CssClass = "";
			$comunidad->com_viv->ViewCustomAttributes = "";

			// com_dep_cod
			$comunidad->com_dep_cod->HrefValue = "";
			$comunidad->com_dep_cod->TooltipValue = "";

			// com_prv_cod
			$comunidad->com_prv_cod->HrefValue = "";
			$comunidad->com_prv_cod->TooltipValue = "";

			// com_mun_cod
			$comunidad->com_mun_cod->HrefValue = "";
			$comunidad->com_mun_cod->TooltipValue = "";

			// com_cor
			$comunidad->com_cor->HrefValue = "";
			$comunidad->com_cor->TooltipValue = "";

			// com_cod
			$comunidad->com_cod->HrefValue = "";
			$comunidad->com_cod->TooltipValue = "";

			// com_nom
			$comunidad->com_nom->HrefValue = "";
			$comunidad->com_nom->TooltipValue = "";

			// com_clo
			$comunidad->com_clo->HrefValue = "";
			$comunidad->com_clo->TooltipValue = "";

			// com_pob
			$comunidad->com_pob->HrefValue = "";
			$comunidad->com_pob->TooltipValue = "";

			// com_hom
			$comunidad->com_hom->HrefValue = "";
			$comunidad->com_hom->TooltipValue = "";

			// com_muj
			$comunidad->com_muj->HrefValue = "";
			$comunidad->com_muj->TooltipValue = "";

			// com_viv
			$comunidad->com_viv->HrefValue = "";
			$comunidad->com_viv->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($comunidad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$comunidad->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $comunidad;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $comunidad->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($comunidad->ExportAll) {
			$this->lDisplayRecs = $this->lTotalRecs;
			$this->lStopRec = $this->lTotalRecs;
		} else { // Export one page only
			$this->SetUpStartRec(); // Set up start record position

			// Set the last record to display
			if ($this->lDisplayRecs < 0) {
				$this->lStopRec = $this->lTotalRecs;
			} else {
				$this->lStopRec = $this->lStartRec + $this->lDisplayRecs - 1;
			}
		}
		if ($bSelectLimit)
			$rs = $this->LoadRecordset($this->lStartRec-1, $this->lDisplayRecs);
		if (!$rs) {
			header("Content-Type:"); // Remove header
			header("Content-Disposition:");
			$this->ShowMessage();
			return;
		}
		if ($comunidad->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($comunidad, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($comunidad->com_dep_cod);
				$ExportDoc->ExportCaption($comunidad->com_prv_cod);
				$ExportDoc->ExportCaption($comunidad->com_mun_cod);
				$ExportDoc->ExportCaption($comunidad->com_cor);
				$ExportDoc->ExportCaption($comunidad->com_cod);
				$ExportDoc->ExportCaption($comunidad->com_nom);
				$ExportDoc->ExportCaption($comunidad->com_clo);
				$ExportDoc->ExportCaption($comunidad->com_pob);
				$ExportDoc->ExportCaption($comunidad->com_hom);
				$ExportDoc->ExportCaption($comunidad->com_muj);
				$ExportDoc->ExportCaption($comunidad->com_viv);
				$ExportDoc->EndExportRow();
			}
		}

		// Move to first record
		$this->lRecCnt = $this->lStartRec - 1;
		if (!$rs->EOF) {
			$rs->MoveFirst();
			if (!$bSelectLimit && $this->lStartRec > 1)
				$rs->Move($this->lStartRec - 1);
		}
		while (!$rs->EOF && $this->lRecCnt < $this->lStopRec) {
			$this->lRecCnt++;
			if (intval($this->lRecCnt) >= intval($this->lStartRec)) {
				$this->LoadRowValues($rs);

				// Render row
				$comunidad->CssClass = "";
				$comunidad->CssStyle = "";
				$comunidad->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($comunidad->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('com_dep_cod', $comunidad->com_dep_cod->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_prv_cod', $comunidad->com_prv_cod->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_mun_cod', $comunidad->com_mun_cod->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_cor', $comunidad->com_cor->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_cod', $comunidad->com_cod->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_nom', $comunidad->com_nom->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_clo', $comunidad->com_clo->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_pob', $comunidad->com_pob->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_hom', $comunidad->com_hom->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_muj', $comunidad->com_muj->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
					$XmlDoc->AddField('com_viv', $comunidad->com_viv->ExportValue($comunidad->Export, $comunidad->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($comunidad->com_dep_cod);
					$ExportDoc->ExportField($comunidad->com_prv_cod);
					$ExportDoc->ExportField($comunidad->com_mun_cod);
					$ExportDoc->ExportField($comunidad->com_cor);
					$ExportDoc->ExportField($comunidad->com_cod);
					$ExportDoc->ExportField($comunidad->com_nom);
					$ExportDoc->ExportField($comunidad->com_clo);
					$ExportDoc->ExportField($comunidad->com_pob);
					$ExportDoc->ExportField($comunidad->com_hom);
					$ExportDoc->ExportField($comunidad->com_muj);
					$ExportDoc->ExportField($comunidad->com_viv);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($comunidad->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($comunidad->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($comunidad->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($comunidad->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($comunidad->ExportReturnUrl());
		} else {
			echo $ExportDoc->Text;
		}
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
