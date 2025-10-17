<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "provinciainfo.php" ?>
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
$provincia_delete = new cprovincia_delete();
$Page =& $provincia_delete;

// Page init
$provincia_delete->Page_Init();

// Page main
$provincia_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var provincia_delete = new ew_Page("provincia_delete");

// page properties
provincia_delete.PageID = "delete"; // page ID
provincia_delete.FormID = "fprovinciadelete"; // form ID
var EW_PAGE_ID = provincia_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
provincia_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
provincia_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
provincia_delete.ValidateRequired = false; // no JavaScript validation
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
<?php

// Load records for display
if ($rs = $provincia_delete->LoadRecordset())
	$provincia_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($provincia_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$provincia_delete->Page_Terminate("provincialist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $provincia->TableCaption() ?><br><br>
<a href="<?php echo $provincia->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$provincia_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="provincia">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($provincia_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $provincia->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $provincia->prv_dep_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $provincia->prv_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $provincia->prv_nom->FldCaption() ?></td>
		<td valign="top"><?php echo $provincia->prv_pob->FldCaption() ?></td>
		<td valign="top"><?php echo $provincia->prv_hom->FldCaption() ?></td>
		<td valign="top"><?php echo $provincia->prv_muj->FldCaption() ?></td>
		<td valign="top"><?php echo $provincia->prv_viv->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$provincia_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$provincia_delete->lRecCnt++;

	// Set row properties
	$provincia->CssClass = "";
	$provincia->CssStyle = "";
	$provincia->RowAttrs = array();
	$provincia->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$provincia_delete->LoadRowValues($rs);

	// Render row
	$provincia_delete->RenderRow();
?>
	<tr<?php echo $provincia->RowAttributes() ?>>
		<td<?php echo $provincia->prv_dep_cod->CellAttributes() ?>>
<div<?php echo $provincia->prv_dep_cod->ViewAttributes() ?>><?php echo $provincia->prv_dep_cod->ListViewValue() ?></div></td>
		<td<?php echo $provincia->prv_cod->CellAttributes() ?>>
<div<?php echo $provincia->prv_cod->ViewAttributes() ?>><?php echo $provincia->prv_cod->ListViewValue() ?></div></td>
		<td<?php echo $provincia->prv_nom->CellAttributes() ?>>
<div<?php echo $provincia->prv_nom->ViewAttributes() ?>><?php echo $provincia->prv_nom->ListViewValue() ?></div></td>
		<td<?php echo $provincia->prv_pob->CellAttributes() ?>>
<div<?php echo $provincia->prv_pob->ViewAttributes() ?>><?php echo $provincia->prv_pob->ListViewValue() ?></div></td>
		<td<?php echo $provincia->prv_hom->CellAttributes() ?>>
<div<?php echo $provincia->prv_hom->ViewAttributes() ?>><?php echo $provincia->prv_hom->ListViewValue() ?></div></td>
		<td<?php echo $provincia->prv_muj->CellAttributes() ?>>
<div<?php echo $provincia->prv_muj->ViewAttributes() ?>><?php echo $provincia->prv_muj->ListViewValue() ?></div></td>
		<td<?php echo $provincia->prv_viv->CellAttributes() ?>>
<div<?php echo $provincia->prv_viv->ViewAttributes() ?>><?php echo $provincia->prv_viv->ListViewValue() ?></div></td>
	</tr>
<?php
	$rs->MoveNext();
}
$rs->Close();
?>
</tbody>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="Action" id="Action" value="<?php echo ew_BtnCaption($Language->Phrase("DeleteBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$provincia_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class cprovincia_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'provincia';

	// Page object name
	var $PageObjName = 'provincia_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $provincia;
		if ($provincia->UseTokenInUrl) $PageUrl .= "t=" . $provincia->TableVar . "&"; // Add page token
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
		global $objForm, $provincia;
		if ($provincia->UseTokenInUrl) {
			if ($objForm)
				return ($provincia->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($provincia->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cprovincia_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (provincia)
		$GLOBALS["provincia"] = new cprovincia();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'provincia', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $provincia;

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
	var $lTotalRecs = 0;
	var $lRecCnt;
	var $arRecKeys = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $provincia;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["prv_dep_cod"] <> "") {
			$provincia->prv_dep_cod->setQueryStringValue($_GET["prv_dep_cod"]);
			if (!is_numeric($provincia->prv_dep_cod->QueryStringValue))
				$this->Page_Terminate("provincialist.php"); // Prevent SQL injection, exit
			$sKey .= $provincia->prv_dep_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if (@$_GET["prv_cod"] <> "") {
			$provincia->prv_cod->setQueryStringValue($_GET["prv_cod"]);
			if ($sKey <> "") $sKey .= EW_COMPOSITE_KEY_SEPARATOR;
			$sKey .= $provincia->prv_cod->QueryStringValue;
		} else {
			$bSingleDelete = FALSE;
		}
		if ($bSingleDelete) {
			$nKeySelected = 1; // Set up key selected count
			$this->arRecKeys[0] = $sKey;
		} else {
			if (isset($_POST["key_m"])) { // Key in form
				$nKeySelected = count($_POST["key_m"]); // Set up key selected count
				$this->arRecKeys = ew_StripSlashes($_POST["key_m"]);
			}
		}
		if ($nKeySelected <= 0)
			$this->Page_Terminate("provincialist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";
			$arKeyFlds = explode(EW_COMPOSITE_KEY_SEPARATOR, trim($sKey)); // Split key by separator
			if (count($arKeyFlds) <> 2)
				$this->Page_Terminate($provincia->getReturnUrl()); // Invalid key, exit

			// Set up key field
			$sKeyFld = $arKeyFlds[0];
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("provincialist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`prv_dep_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";

			// Set up key field
			$sKeyFld = $arKeyFlds[1];
			$sFilter .= "`prv_cod`='" . ew_AdjustSql($sKeyFld) . "' AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in provincia class, provinciainfo.php

		$provincia->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$provincia->CurrentAction = $_POST["a_delete"];
		} else {
			$provincia->CurrentAction = "I"; // Display record
		}
		switch ($provincia->CurrentAction) {
			case "D": // Delete
				$provincia->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($provincia->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $provincia;
		$DeleteRows = TRUE;
		$sWrkFilter = $provincia->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in provincia class, provinciainfo.php

		$provincia->CurrentFilter = $sWrkFilter;
		$sSql = $provincia->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE) {
			return FALSE;
		} elseif ($rs->EOF) {
			$this->setMessage($Language->Phrase("NoRecord")); // No record found
			$rs->Close();
			return FALSE;
		}
		$conn->BeginTrans();

		// Clone old rows
		$rsold = ($rs) ? $rs->GetRows() : array();
		if ($rs)
			$rs->Close();

		// Call row deleting event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$DeleteRows = $provincia->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['prv_dep_cod'];
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['prv_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($provincia->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($provincia->CancelMessage <> "") {
				$this->setMessage($provincia->CancelMessage);
				$provincia->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("DeleteCancelled"));
			}
		}
		if ($DeleteRows) {
			$conn->CommitTrans(); // Commit the changes
		} else {
			$conn->RollbackTrans(); // Rollback changes
		}

		// Call Row Deleted event
		if ($DeleteRows) {
			foreach ($rsold as $row) {
				$provincia->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $provincia;

		// Call Recordset Selecting event
		$provincia->Recordset_Selecting($provincia->CurrentFilter);

		// Load List page SQL
		$sSql = $provincia->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$provincia->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $provincia;
		$sFilter = $provincia->KeyFilter();

		// Call Row Selecting event
		$provincia->Row_Selecting($sFilter);

		// Load SQL based on filter
		$provincia->CurrentFilter = $sFilter;
		$sSql = $provincia->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$provincia->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $provincia;
		$provincia->prv_dep_cod->setDbValue($rs->fields('prv_dep_cod'));
		$provincia->prv_cod->setDbValue($rs->fields('prv_cod'));
		$provincia->prv_nom->setDbValue($rs->fields('prv_nom'));
		$provincia->prv_pob->setDbValue($rs->fields('prv_pob'));
		$provincia->prv_hom->setDbValue($rs->fields('prv_hom'));
		$provincia->prv_muj->setDbValue($rs->fields('prv_muj'));
		$provincia->prv_viv->setDbValue($rs->fields('prv_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $provincia;

		// Initialize URLs
		// Call Row_Rendering event

		$provincia->Row_Rendering();

		// Common render codes for all row types
		// prv_dep_cod

		$provincia->prv_dep_cod->CellCssStyle = ""; $provincia->prv_dep_cod->CellCssClass = "";
		$provincia->prv_dep_cod->CellAttrs = array(); $provincia->prv_dep_cod->ViewAttrs = array(); $provincia->prv_dep_cod->EditAttrs = array();

		// prv_cod
		$provincia->prv_cod->CellCssStyle = ""; $provincia->prv_cod->CellCssClass = "";
		$provincia->prv_cod->CellAttrs = array(); $provincia->prv_cod->ViewAttrs = array(); $provincia->prv_cod->EditAttrs = array();

		// prv_nom
		$provincia->prv_nom->CellCssStyle = ""; $provincia->prv_nom->CellCssClass = "";
		$provincia->prv_nom->CellAttrs = array(); $provincia->prv_nom->ViewAttrs = array(); $provincia->prv_nom->EditAttrs = array();

		// prv_pob
		$provincia->prv_pob->CellCssStyle = ""; $provincia->prv_pob->CellCssClass = "";
		$provincia->prv_pob->CellAttrs = array(); $provincia->prv_pob->ViewAttrs = array(); $provincia->prv_pob->EditAttrs = array();

		// prv_hom
		$provincia->prv_hom->CellCssStyle = ""; $provincia->prv_hom->CellCssClass = "";
		$provincia->prv_hom->CellAttrs = array(); $provincia->prv_hom->ViewAttrs = array(); $provincia->prv_hom->EditAttrs = array();

		// prv_muj
		$provincia->prv_muj->CellCssStyle = ""; $provincia->prv_muj->CellCssClass = "";
		$provincia->prv_muj->CellAttrs = array(); $provincia->prv_muj->ViewAttrs = array(); $provincia->prv_muj->EditAttrs = array();

		// prv_viv
		$provincia->prv_viv->CellCssStyle = ""; $provincia->prv_viv->CellCssClass = "";
		$provincia->prv_viv->CellAttrs = array(); $provincia->prv_viv->ViewAttrs = array(); $provincia->prv_viv->EditAttrs = array();
		if ($provincia->RowType == EW_ROWTYPE_VIEW) { // View row

			// prv_dep_cod
			if (strval($provincia->prv_dep_cod->CurrentValue) <> "") {
				$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($provincia->prv_dep_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$provincia->prv_dep_cod->ViewValue = $rswrk->fields('dep_nom');
					$rswrk->Close();
				} else {
					$provincia->prv_dep_cod->ViewValue = $provincia->prv_dep_cod->CurrentValue;
				}
			} else {
				$provincia->prv_dep_cod->ViewValue = NULL;
			}
			$provincia->prv_dep_cod->CssStyle = "";
			$provincia->prv_dep_cod->CssClass = "";
			$provincia->prv_dep_cod->ViewCustomAttributes = "";

			// prv_cod
			$provincia->prv_cod->ViewValue = $provincia->prv_cod->CurrentValue;
			$provincia->prv_cod->CssStyle = "";
			$provincia->prv_cod->CssClass = "";
			$provincia->prv_cod->ViewCustomAttributes = "";

			// prv_nom
			$provincia->prv_nom->ViewValue = $provincia->prv_nom->CurrentValue;
			$provincia->prv_nom->CssStyle = "";
			$provincia->prv_nom->CssClass = "";
			$provincia->prv_nom->ViewCustomAttributes = "";

			// prv_pob
			$provincia->prv_pob->ViewValue = $provincia->prv_pob->CurrentValue;
			$provincia->prv_pob->CssStyle = "";
			$provincia->prv_pob->CssClass = "";
			$provincia->prv_pob->ViewCustomAttributes = "";

			// prv_hom
			$provincia->prv_hom->ViewValue = $provincia->prv_hom->CurrentValue;
			$provincia->prv_hom->CssStyle = "";
			$provincia->prv_hom->CssClass = "";
			$provincia->prv_hom->ViewCustomAttributes = "";

			// prv_muj
			$provincia->prv_muj->ViewValue = $provincia->prv_muj->CurrentValue;
			$provincia->prv_muj->CssStyle = "";
			$provincia->prv_muj->CssClass = "";
			$provincia->prv_muj->ViewCustomAttributes = "";

			// prv_viv
			$provincia->prv_viv->ViewValue = $provincia->prv_viv->CurrentValue;
			$provincia->prv_viv->CssStyle = "";
			$provincia->prv_viv->CssClass = "";
			$provincia->prv_viv->ViewCustomAttributes = "";

			// prv_dep_cod
			$provincia->prv_dep_cod->HrefValue = "";
			$provincia->prv_dep_cod->TooltipValue = "";

			// prv_cod
			$provincia->prv_cod->HrefValue = "";
			$provincia->prv_cod->TooltipValue = "";

			// prv_nom
			$provincia->prv_nom->HrefValue = "";
			$provincia->prv_nom->TooltipValue = "";

			// prv_pob
			$provincia->prv_pob->HrefValue = "";
			$provincia->prv_pob->TooltipValue = "";

			// prv_hom
			$provincia->prv_hom->HrefValue = "";
			$provincia->prv_hom->TooltipValue = "";

			// prv_muj
			$provincia->prv_muj->HrefValue = "";
			$provincia->prv_muj->TooltipValue = "";

			// prv_viv
			$provincia->prv_viv->HrefValue = "";
			$provincia->prv_viv->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($provincia->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$provincia->Row_Rendered();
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
}
?>
