<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "beneficio_tipoinfo.php" ?>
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
$beneficio_tipo_delete = new cbeneficio_tipo_delete();
$Page =& $beneficio_tipo_delete;

// Page init
$beneficio_tipo_delete->Page_Init();

// Page main
$beneficio_tipo_delete->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var beneficio_tipo_delete = new ew_Page("beneficio_tipo_delete");

// page properties
beneficio_tipo_delete.PageID = "delete"; // page ID
beneficio_tipo_delete.FormID = "fbeneficio_tipodelete"; // form ID
var EW_PAGE_ID = beneficio_tipo_delete.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
beneficio_tipo_delete.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
beneficio_tipo_delete.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
beneficio_tipo_delete.ValidateRequired = false; // no JavaScript validation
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
if ($rs = $beneficio_tipo_delete->LoadRecordset())
	$beneficio_tipo_deletelTotalRecs = $rs->RecordCount(); // Get record count
if ($beneficio_tipo_deletelTotalRecs <= 0) { // No record found, exit
	if ($rs)
		$rs->Close();
	$beneficio_tipo_delete->Page_Terminate("beneficio_tipolist.php"); // Return to list
}
?>
<p><span class="phpmaker"><?php echo $Language->Phrase("Delete") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $beneficio_tipo->TableCaption() ?><br><br>
<a href="<?php echo $beneficio_tipo->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$beneficio_tipo_delete->ShowMessage();
?>
<form action="<?php echo ew_CurrentPage() ?>" method="post">
<p>
<input type="hidden" name="t" id="t" value="beneficio_tipo">
<input type="hidden" name="a_delete" id="a_delete" value="D">
<?php foreach ($beneficio_tipo_delete->arRecKeys as $key) { ?>
<input type="hidden" name="key_m[]" id="key_m[]" value="<?php echo ew_HtmlEncode($key) ?>">
<?php } ?>
<table class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable ewTableSeparate">
<?php echo $beneficio_tipo->TableCustomInnerHtml ?>
	<thead>
	<tr class="ewTableHeader">
		<td valign="top"><?php echo $beneficio_tipo->bti_cod->FldCaption() ?></td>
		<td valign="top"><?php echo $beneficio_tipo->bti_nom->FldCaption() ?></td>
		<td valign="top"><?php echo $beneficio_tipo->bti_des->FldCaption() ?></td>
		<td valign="top"><?php echo $beneficio_tipo->bti_uni_cod->FldCaption() ?></td>
	</tr>
	</thead>
	<tbody>
<?php
$beneficio_tipo_delete->lRecCnt = 0;
$i = 0;
while (!$rs->EOF) {
	$beneficio_tipo_delete->lRecCnt++;

	// Set row properties
	$beneficio_tipo->CssClass = "";
	$beneficio_tipo->CssStyle = "";
	$beneficio_tipo->RowAttrs = array();
	$beneficio_tipo->RowType = EW_ROWTYPE_VIEW; // View

	// Get the field contents
	$beneficio_tipo_delete->LoadRowValues($rs);

	// Render row
	$beneficio_tipo_delete->RenderRow();
?>
	<tr<?php echo $beneficio_tipo->RowAttributes() ?>>
		<td<?php echo $beneficio_tipo->bti_cod->CellAttributes() ?>>
<div<?php echo $beneficio_tipo->bti_cod->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_cod->ListViewValue() ?></div></td>
		<td<?php echo $beneficio_tipo->bti_nom->CellAttributes() ?>>
<div<?php echo $beneficio_tipo->bti_nom->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_nom->ListViewValue() ?></div></td>
		<td<?php echo $beneficio_tipo->bti_des->CellAttributes() ?>>
<div<?php echo $beneficio_tipo->bti_des->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_des->ListViewValue() ?></div></td>
		<td<?php echo $beneficio_tipo->bti_uni_cod->CellAttributes() ?>>
<div<?php echo $beneficio_tipo->bti_uni_cod->ViewAttributes() ?>><?php echo $beneficio_tipo->bti_uni_cod->ListViewValue() ?></div></td>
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
$beneficio_tipo_delete->Page_Terminate();
?>
<?php

//
// Page class
//
class cbeneficio_tipo_delete {

	// Page ID
	var $PageID = 'delete';

	// Table name
	var $TableName = 'beneficio_tipo';

	// Page object name
	var $PageObjName = 'beneficio_tipo_delete';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $beneficio_tipo;
		if ($beneficio_tipo->UseTokenInUrl) $PageUrl .= "t=" . $beneficio_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $beneficio_tipo;
		if ($beneficio_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($beneficio_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($beneficio_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cbeneficio_tipo_delete() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (beneficio_tipo)
		$GLOBALS["beneficio_tipo"] = new cbeneficio_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'delete', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'beneficio_tipo', TRUE);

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
		global $beneficio_tipo;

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
		global $Language, $beneficio_tipo;

		// Load key parameters
		$sKey = "";
		$bSingleDelete = TRUE; // Initialize as single delete
		$nKeySelected = 0; // Initialize selected key count
		$sFilter = "";
		if (@$_GET["bti_cod"] <> "") {
			$beneficio_tipo->bti_cod->setQueryStringValue($_GET["bti_cod"]);
			if (!is_numeric($beneficio_tipo->bti_cod->QueryStringValue))
				$this->Page_Terminate("beneficio_tipolist.php"); // Prevent SQL injection, exit
			$sKey .= $beneficio_tipo->bti_cod->QueryStringValue;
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
			$this->Page_Terminate("beneficio_tipolist.php"); // No key specified, return to list

		// Build filter
		foreach ($this->arRecKeys as $sKey) {
			$sFilter .= "(";

			// Set up key field
			$sKeyFld = $sKey;
			if (!is_numeric($sKeyFld))
				$this->Page_Terminate("beneficio_tipolist.php"); // Prevent SQL injection, return to list
			$sFilter .= "`bti_cod`=" . ew_AdjustSql($sKeyFld) . " AND ";
			if (substr($sFilter, -5) == " AND ") $sFilter = substr($sFilter, 0, strlen($sFilter)-5) . ") OR ";
		}
		if (substr($sFilter, -4) == " OR ") $sFilter = substr($sFilter, 0, strlen($sFilter)-4);

		// Set up filter (SQL WHHERE clause) and get return SQL
		// SQL constructor in beneficio_tipo class, beneficio_tipoinfo.php

		$beneficio_tipo->CurrentFilter = $sFilter;

		// Get action
		if (@$_POST["a_delete"] <> "") {
			$beneficio_tipo->CurrentAction = $_POST["a_delete"];
		} else {
			$beneficio_tipo->CurrentAction = "I"; // Display record
		}
		switch ($beneficio_tipo->CurrentAction) {
			case "D": // Delete
				$beneficio_tipo->SendEmail = TRUE; // Send email on delete success
				if ($this->DeleteRows()) { // delete rows
					$this->setMessage($Language->Phrase("DeleteSuccess")); // Set up success message
					$this->Page_Terminate($beneficio_tipo->getReturnUrl()); // Return to caller
				}
		}
	}

	//
	// Delete records based on current filter
	//
	function DeleteRows() {
		global $conn, $Language, $Security, $beneficio_tipo;
		$DeleteRows = TRUE;
		$sWrkFilter = $beneficio_tipo->CurrentFilter;

		// Set up filter (SQL WHERE clause) and get return SQL
		// SQL constructor in beneficio_tipo class, beneficio_tipoinfo.php

		$beneficio_tipo->CurrentFilter = $sWrkFilter;
		$sSql = $beneficio_tipo->SQL();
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
				$DeleteRows = $beneficio_tipo->Row_Deleting($row);
				if (!$DeleteRows) break;
			}
		}
		if ($DeleteRows) {
			$sKey = "";
			foreach ($rsold as $row) {
				$sThisKey = "";
				if ($sThisKey <> "") $sThisKey .= EW_COMPOSITE_KEY_SEPARATOR;
				$sThisKey .= $row['bti_cod'];
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$DeleteRows = $conn->Execute($beneficio_tipo->DeleteSQL($row)); // Delete
				$conn->raiseErrorFn = '';
				if ($DeleteRows === FALSE)
					break;
				if ($sKey <> "") $sKey .= ", ";
				$sKey .= $sThisKey;
			}
		} else {

			// Set up error message
			if ($beneficio_tipo->CancelMessage <> "") {
				$this->setMessage($beneficio_tipo->CancelMessage);
				$beneficio_tipo->CancelMessage = "";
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
				$beneficio_tipo->Row_Deleted($row);
			}	
		}
		return $DeleteRows;
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $beneficio_tipo;

		// Call Recordset Selecting event
		$beneficio_tipo->Recordset_Selecting($beneficio_tipo->CurrentFilter);

		// Load List page SQL
		$sSql = $beneficio_tipo->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$beneficio_tipo->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $beneficio_tipo;
		$sFilter = $beneficio_tipo->KeyFilter();

		// Call Row Selecting event
		$beneficio_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$beneficio_tipo->CurrentFilter = $sFilter;
		$sSql = $beneficio_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$beneficio_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $beneficio_tipo;
		$beneficio_tipo->bti_cod->setDbValue($rs->fields('bti_cod'));
		$beneficio_tipo->bti_nom->setDbValue($rs->fields('bti_nom'));
		$beneficio_tipo->bti_des->setDbValue($rs->fields('bti_des'));
		$beneficio_tipo->bti_obs->setDbValue($rs->fields('bti_obs'));
		$beneficio_tipo->bti_uni_cod->setDbValue($rs->fields('bti_uni_cod'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $beneficio_tipo;

		// Initialize URLs
		// Call Row_Rendering event

		$beneficio_tipo->Row_Rendering();

		// Common render codes for all row types
		// bti_cod

		$beneficio_tipo->bti_cod->CellCssStyle = ""; $beneficio_tipo->bti_cod->CellCssClass = "";
		$beneficio_tipo->bti_cod->CellAttrs = array(); $beneficio_tipo->bti_cod->ViewAttrs = array(); $beneficio_tipo->bti_cod->EditAttrs = array();

		// bti_nom
		$beneficio_tipo->bti_nom->CellCssStyle = ""; $beneficio_tipo->bti_nom->CellCssClass = "";
		$beneficio_tipo->bti_nom->CellAttrs = array(); $beneficio_tipo->bti_nom->ViewAttrs = array(); $beneficio_tipo->bti_nom->EditAttrs = array();

		// bti_des
		$beneficio_tipo->bti_des->CellCssStyle = ""; $beneficio_tipo->bti_des->CellCssClass = "";
		$beneficio_tipo->bti_des->CellAttrs = array(); $beneficio_tipo->bti_des->ViewAttrs = array(); $beneficio_tipo->bti_des->EditAttrs = array();

		// bti_uni_cod
		$beneficio_tipo->bti_uni_cod->CellCssStyle = ""; $beneficio_tipo->bti_uni_cod->CellCssClass = "";
		$beneficio_tipo->bti_uni_cod->CellAttrs = array(); $beneficio_tipo->bti_uni_cod->ViewAttrs = array(); $beneficio_tipo->bti_uni_cod->EditAttrs = array();
		if ($beneficio_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// bti_cod
			$beneficio_tipo->bti_cod->ViewValue = $beneficio_tipo->bti_cod->CurrentValue;
			$beneficio_tipo->bti_cod->CssStyle = "";
			$beneficio_tipo->bti_cod->CssClass = "";
			$beneficio_tipo->bti_cod->ViewCustomAttributes = "";

			// bti_nom
			$beneficio_tipo->bti_nom->ViewValue = $beneficio_tipo->bti_nom->CurrentValue;
			$beneficio_tipo->bti_nom->CssStyle = "";
			$beneficio_tipo->bti_nom->CssClass = "";
			$beneficio_tipo->bti_nom->ViewCustomAttributes = "";

			// bti_des
			$beneficio_tipo->bti_des->ViewValue = $beneficio_tipo->bti_des->CurrentValue;
			$beneficio_tipo->bti_des->CssStyle = "";
			$beneficio_tipo->bti_des->CssClass = "";
			$beneficio_tipo->bti_des->ViewCustomAttributes = "";

			// bti_uni_cod
			if (strval($beneficio_tipo->bti_uni_cod->CurrentValue) <> "") {
				$sFilterWrk = "`uni_cod` = " . ew_AdjustSql($beneficio_tipo->bti_uni_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `uni_nom` FROM `unidad`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$beneficio_tipo->bti_uni_cod->ViewValue = $rswrk->fields('uni_nom');
					$rswrk->Close();
				} else {
					$beneficio_tipo->bti_uni_cod->ViewValue = $beneficio_tipo->bti_uni_cod->CurrentValue;
				}
			} else {
				$beneficio_tipo->bti_uni_cod->ViewValue = NULL;
			}
			$beneficio_tipo->bti_uni_cod->CssStyle = "";
			$beneficio_tipo->bti_uni_cod->CssClass = "";
			$beneficio_tipo->bti_uni_cod->ViewCustomAttributes = "";

			// bti_cod
			$beneficio_tipo->bti_cod->HrefValue = "";
			$beneficio_tipo->bti_cod->TooltipValue = "";

			// bti_nom
			$beneficio_tipo->bti_nom->HrefValue = "";
			$beneficio_tipo->bti_nom->TooltipValue = "";

			// bti_des
			$beneficio_tipo->bti_des->HrefValue = "";
			$beneficio_tipo->bti_des->TooltipValue = "";

			// bti_uni_cod
			$beneficio_tipo->bti_uni_cod->HrefValue = "";
			$beneficio_tipo->bti_uni_cod->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($beneficio_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$beneficio_tipo->Row_Rendered();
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
